<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

/**
 * Lightweight TF-IDF and cosine-similarity recommender for destination text.
 * The score is a relative content match, not a user rating or popularity score.
 */
class ContentBasedRecommender
{
    private const STOP_WORDS = [
        'ada', 'adalah', 'agar', 'akan', 'anda', 'atau', 'bagi', 'bahwa', 'baik', 'banyak', 'beberapa', 'belum',
        'bersama', 'bisa', 'dalam', 'dan', 'dari', 'dengan', 'di', 'ini', 'itu', 'ke', 'kepada', 'karena', 'kami',
        'kamu', 'ke', 'lebih', 'mereka', 'oleh', 'pada', 'para', 'saat', 'saja', 'sebagai', 'sebuah', 'secara',
        'serta', 'sudah', 'tidak', 'untuk', 'yang', 'wisata', 'wisatawan', 'destinasi', 'pandeglang',
    ];

    public function __construct(private IndonesianStemmer $stemmer) {}

    public function rank(Collection $destinations, string $query, array $interests = []): Collection
    {
        $queryText = trim($query.' '.implode(' ', $interests));
        if ($queryText === '') {
            return $destinations;
        }

        $prices = $destinations->pluck('price')->map(fn ($price) => (float) $price)->sort()->values();
        $medianPrice = $prices->isEmpty()
            ? 0.0
            : (float) ($prices->count() % 2
                ? $prices->get((int) floor($prices->count() / 2))
                : ($prices->get((int) ($prices->count() / 2) - 1) + $prices->get((int) ($prices->count() / 2))) / 2);

        $documents = $destinations->values()->map(function ($destination) use ($medianPrice) {
            $priceBand = (float) $destination->price <= $medianPrice
                ? 'harga murah terjangkau hemat ekonomis rendah'
                : 'harga mahal premium tinggi';
            $numericPrice = (string) (int) round((float) $destination->price);

            return $this->tokens(implode(' ', array_filter([
                $destination->name,
                $destination->category,
                $destination->location,
                $destination->description,
                $destination->features,
                'harga '.$numericPrice,
                $priceBand,
            ])));
        })->all();

        $queryTokens = $this->tokens($queryText);
        $allTerms = array_keys($queryTokens);
        foreach ($documents as $document) {
            $allTerms = array_merge($allTerms, array_keys($document));
        }
        $vocabulary = array_unique($allTerms);
        $documentCount = max(count($documents), 1);
        $documentFrequency = [];

        foreach ($vocabulary as $term) {
            $documentFrequency[$term] = count(array_filter(
                $documents,
                fn (array $tokens) => ($tokens[$term] ?? 0) > 0,
            ));
        }

        $queryVector = $this->tfIdf($queryTokens, $documentFrequency, $documentCount);
        $queryNorm = $this->norm($queryVector);

        return $destinations->values()->map(function ($destination, $index) use ($documents, $documentFrequency, $documentCount, $queryVector, $queryNorm, $queryTokens) {
            $documentVector = $this->tfIdf($documents[$index], $documentFrequency, $documentCount);
            $documentNorm = $this->norm($documentVector);
            $dotProduct = 0.0;

            foreach ($queryVector as $term => $weight) {
                $dotProduct += $weight * ($documentVector[$term] ?? 0.0);
            }

            $similarity = ($queryNorm > 0 && $documentNorm > 0)
                ? $dotProduct / ($queryNorm * $documentNorm)
                : 0.0;
            $matches = array_values(array_intersect(array_keys($queryTokens), array_keys($documents[$index])));

            $destination->setAttribute('recommendation_score', $similarity);
            $destination->setAttribute('recommendation_reason', $matches
                ? 'Cocok pada: '.implode(', ', array_slice($matches, 0, 3))
                : 'Belum ditemukan kata yang sama; lihat detail untuk membandingkan.');

            return $destination;
        })->filter(fn ($destination) => $destination->recommendation_score > 0)
            ->sortByDesc('recommendation_score')
            ->map(function ($destination) {
                $destination->setAttribute('recommendation_score', (int) round($destination->recommendation_score * 100));

                return $destination;
            })->values();
    }

    private function tokens(string $text): array
    {
        $normalized = Str::lower($text);
        $parts = preg_split('/[^\pL\pN]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = [];

        foreach ($parts as $word) {
            if (mb_strlen($word) <= 2 || in_array($word, self::STOP_WORDS, true)) {
                continue;
            }

            $term = preg_match('/\pL/u', $word) ? $this->stemmer->stem($word) : $word;

            if (mb_strlen($term) > 2 && ! in_array($term, self::STOP_WORDS, true)) {
                $tokens[] = $term;
            }
        }

        return array_count_values($tokens);
    }

    private function tfIdf(array $terms, array $documentFrequency, int $documentCount): array
    {
        $total = max(array_sum($terms), 1);
        $vector = [];

        foreach ($terms as $term => $frequency) {
            $idf = log(1 + ($documentCount / (1 + ($documentFrequency[$term] ?? 0))));
            $vector[$term] = ($frequency / $total) * $idf;
        }

        return $vector;
    }

    private function norm(array $vector): float
    {
        return sqrt(array_sum(array_map(fn (float $weight) => $weight ** 2, $vector)));
    }
}


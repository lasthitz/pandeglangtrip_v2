<?php

namespace App\Services;

use RuntimeException;
use Sastrawi\Stemmer\CachedStemmer;
use Sastrawi\Stemmer\StemmerFactory;

/**
 * Indonesian word stemmer backed by the Sastrawi dictionary shipped with this app.
 * The dictionary is kept in resources so Composer's distribution archive does not
 * need to provide the library's ignored data file.
 */
class IndonesianStemmer
{
    private ?CachedStemmer $stemmer = null;

    public function stem(string $word): string
    {
        return $this->stemmer()->stem($word);
    }

    private function stemmer(): CachedStemmer
    {
        if ($this->stemmer) {
            return $this->stemmer;
        }

        $factory = new class extends StemmerFactory
        {
            protected function getWordsFromFile()
            {
                $path = resource_path('nlp/kata-dasar.txt');
                $dictionary = file_get_contents($path);

                if ($dictionary === false || trim($dictionary) === '') {
                    throw new RuntimeException('Kamus kata dasar Sastrawi tidak dapat dibaca.');
                }

                return preg_split('/\r\n|\n|\r/', trim($dictionary)) ?: [];
            }
        };

        return $this->stemmer = $factory->createStemmer();
    }
}

<?php

namespace App\Providers;

use App\Models\DestinationTicket;
use App\Models\DestinationTicketSchedule;
use App\Models\TourPackage;
use App\Models\TourSchedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (config('database.default') !== 'mysql' || ! in_array(config('database.connections.mysql.database'), ['pandeglangtrip_v2', 'pandeglangtrip'], true)) {
            throw new \RuntimeException('PandeglangTrip requires MySQL database pandeglangtrip_v2 or pandeglangtrip.');
        }
        Relation::enforceMorphMap([
            'user' => User::class,
            'destination' => DestinationTicket::class,
            'tour' => TourPackage::class,
            'destination_schedule' => DestinationTicketSchedule::class,
            'tour_schedule' => TourSchedule::class,
        ]);
        Paginator::useBootstrapFive();
    }
}

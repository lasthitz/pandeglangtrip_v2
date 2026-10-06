<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        if(config('database.default')!=='mysql' || config('database.connections.mysql.database')!=='pandeglangtrip_v2') {
            throw new \RuntimeException('PandeglangTrip requires MySQL database pandeglangtrip_v2.');
        }
        Relation::enforceMorphMap(['destination'=>\App\Models\DestinationTicket::class,'tour'=>\App\Models\TourPackage::class,'destination_schedule'=>\App\Models\DestinationTicketSchedule::class,'tour_schedule'=>\App\Models\TourSchedule::class]);
        Paginator::useBootstrapFive();
    }
}
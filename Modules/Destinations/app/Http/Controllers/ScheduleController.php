<?php

namespace Modules\Destinations\Http\Controllers;

use App\Models\DestinationTicket;
use Modules\Pengelola\Http\Controllers\ScheduleManagementController;

class ScheduleController extends ScheduleManagementController
{
    protected string $model = DestinationTicket::class;

    protected string $kind = 'destinations';
}

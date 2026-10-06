<?php

namespace Modules\Tours\Http\Controllers;

use App\Models\TourPackage;
use Modules\Pengelola\Http\Controllers\ScheduleManagementController;

class ScheduleController extends ScheduleManagementController
{
    protected string $model = TourPackage::class;

    protected string $kind = 'tours';
}

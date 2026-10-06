<?php

namespace Modules\Destinations\Http\Controllers;

use App\Models\DestinationTicket;
use Modules\Pengelola\Http\Controllers\ProductManagementController;

class ProductController extends ProductManagementController
{
    protected string $model = DestinationTicket::class;

    protected string $kind = 'destinations';
}

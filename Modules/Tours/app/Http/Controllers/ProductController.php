<?php

namespace Modules\Tours\Http\Controllers;

use App\Models\TourPackage;
use Modules\Pengelola\Http\Controllers\ProductManagementController;

class ProductController extends ProductManagementController
{
    protected string $model = TourPackage::class;

    protected string $kind = 'tours';
}

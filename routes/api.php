<?php

use App\Http\Controllers\Api\OrgChartController;
use Illuminate\Support\Facades\Route;

Route::get('/org-chart', [OrgChartController::class, 'index'])->name('api.org-chart');

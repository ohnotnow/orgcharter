<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;

class OrgChartController extends Controller
{
    public function index(): JsonResponse
    {
        $tree = Employee::getTree();

        $data = $tree->map(fn (Employee $employee) => $employee->toTreeArray())->all();

        return response()->json($data);
    }
}

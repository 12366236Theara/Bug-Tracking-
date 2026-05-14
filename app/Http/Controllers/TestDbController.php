<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TestDbController extends Controller
{
    public function index()
    {
        try {
            DB::connection()->getPdo();

            return response()->json([
                'status' => 'success',
                'message' => 'Database connected successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
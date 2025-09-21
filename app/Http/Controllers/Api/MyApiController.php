<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyApiController extends Controller
{
    public function hello(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Hello! This is my first custom API.',
            'data' => [
                'name' => $request->query('name', 'Guest')
            ]
        ]);
    }
}

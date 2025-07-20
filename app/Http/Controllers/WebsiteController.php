<?php

namespace App\Http\Controllers;

use App\Facades\CircuitBreaker;
use Illuminate\Http\Client\Pool;
use Symfony\Component\HttpFoundation\Response;

class WebsiteController extends Controller
{
    public function sendRequest(): Response
    {
        $responses = CircuitBreaker::pool(fn(Pool $pool) => [
            $pool->get('https://divar.ir/hfgnhfh'),
            $pool->get('https://google.com/'),
        ]);

        return response()->json([
            'success' => 'true',
            'message' => 'Ali Can Do This!',
            'responses' => $responses,
        ], 200);
    }
}

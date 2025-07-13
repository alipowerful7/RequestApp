<?php

namespace App\Http\Controllers;

use App\Enums\CircuitBreaker;
use App\Http\Requests\Website\PostWebsiteRequest;
use App\Services\WebsiteService;
use Exception;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class WebsiteController extends Controller
{
    public function __construct(protected WebsiteService $websiteService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $websites = $this->websiteService->getAllWebsites();

        return response()->json([
            'success' => 'true',
            'message' => 'Websites retrieved successfully',
            'data' => $websites,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostWebsiteRequest $request): Response
    {
        $website = $this->websiteService->createWebsite($request->validated());


        return response()->json([
            'success' => 'true',
            'message' => 'Website created successfully',
            'data' => $website,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): Response
    {
        $this->websiteService->deleteWebsite($id);

        return response()->json([
            'success' => 'true',
            'message' => 'Website deleted successfully',
        ], 200);
    }


    public function sendRequest(): Response
    {
        $websiteConfig = config('websiteConfig');
        $websites = $this->websiteService->getAllWebsites();
        $data2 = [];
        $count = 0;
        $count2 = 0;
        $responses = Http::timeout($websiteConfig['maximumResponseTimeSeconds'])
            ->pool(function (Pool $pool) use ($websites, $websiteConfig) {
                foreach ($websites as $website) {
                    $url = $website->url;
                    $circuitBreakerStatus = $website->circuit_breaker_status;
                    if ($circuitBreakerStatus == CircuitBreaker::Close->value) {
                        $pool->get($url)->then(
                            function ($response) use (&$count) {
                                $count++;
                            },
                            function ($error) use (&$count2) {
                                $count2++;
                            }
                        );
                    } else if ($circuitBreakerStatus == CircuitBreaker::Open->value) {
                        if ((time() - $website->circuit_breaker_open_time) >= $websiteConfig['waitTimeForGoInHalfOpenSecond']) {
                            $this->websiteService->updateCircuitBreakerStatus($website->id, CircuitBreaker::HalfOpen);
                        }
                    } else if ($circuitBreakerStatus == CircuitBreaker::HalfOpen->value) {

                    }
                }
            });


//        $data = [];
//        foreach ($responses as $response) {
//            $data[] = $response->getStatusCode();
//        }

        return response()->json([
            'success' => 'true',
            'message' => 'All Ok!',
            'fulFilled' => $count,
            'rejected' => $count2,
        ], 200);
    }
}

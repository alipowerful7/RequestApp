<?php

namespace App\Http\Controllers;

use App\Facades\CircuitBreaker;
use App\Http\Requests\Website\PostWebsiteRequest;
use App\Services\WebsiteService;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Request;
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
//        $websites = $this->websiteService->getAllWebsites();
//        $responses = CustomPool::circuitBreaker($websites);

        $responses = CircuitBreaker::pool(fn(Pool $pool) => [
            $pool->get('https://divar.ir/sdfjksf'),
            $pool->get('https://google.com/xcdgfgjfdh'),
        ]);


//        $responses = CircuitBreaker::pool([
//            'htt',
//            'aaa',
//            'sigh',
//        ]);


        return response()->json([
            'success' => 'true',
            'message' => 'Ali Can Do This!',
            'responses' => $responses,
        ], 200);
    }
}

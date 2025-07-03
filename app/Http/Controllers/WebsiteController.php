<?php

namespace App\Http\Controllers;

use App\Http\Requests\Website\PostWebsiteRequest;
use App\Jobs\SleepTest;
use App\Jobs\SleepTest2;
use App\Services\WebsiteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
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
        $deleted = $this->websiteService->deleteWebsite($id);
        if (!$deleted) {
            return response()->json([
                'success' => 'false',
                'message' => 'Website not found or could not be deleted',
            ], 404);
        }

        return response()->json([
            'success' => 'true',
            'message' => 'Website deleted successfully',
        ], 200);
    }


    public function sendRequest()
    {
        Bus::batch([
            new SleepTest(),
            new SleepTest2(),
        ])->dispatchAfterResponse();

        return response()->json([
            'success' => 'Ok!',
        ]);
    }
}

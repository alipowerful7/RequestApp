<?php

namespace App\Http\Controllers;

use App\Http\Requests\Website\PostWebsiteRequest;
use App\Jobs\CalculatingAverage;
use App\Services\WebsiteService;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Http\Request;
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
        CalculatingAverage::dispatch($website);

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


    public function sendRequest(): Response
    {
        $start = microtime(true);

        $client = new Client();
        $promises = [];
        $results = [];

        $websites = $this->websiteService->getAllWebsites();

        foreach ($websites as $website) {
            $url = $website->url;

            Log::info("🌐 start ({$url}) at " . now());

            $promises[] = $client->getAsync($url, [
                'verify' => false
            ])->then(
                function ($response) use (&$results, $url) {
                    $results[$url] = [
                        'status' => $response->getStatusCode(),
                        'reason' => $response->getReasonPhrase(),
                    ];

                    Log::info("✅ end ({$url}) at " . now());
                },
                function ($error) use (&$results, $url) {
                    $results[$url] = [
                        'error' => $error->getMessage(),
                    ];

                    Log::error("❌ fail ({$url}): " . $error->getMessage());
                }
            );
        }

        Utils::settle($promises)->wait();
        $end = microtime(true);
        $duration = round($end - $start, 2);

        Log::info("✅ All done in {$duration} seconds.");

        return response()->json([
            'message' => 'Done!',
            'duration' => $duration,
            'responses' => $results,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\Website\PostWebsiteRequest;
use App\Services\WebsiteService;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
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
        $this->websiteService->setAverageResponse($website['url']);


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
//        $client = new Client();
//        $promises = [];
//        $responses = [];


//        $websites = $this->websiteService->getAvailableWebsites();
//
//        foreach ($websites as $website) {
//            $url = $website->url;
//
//            $promises[] = $client->getAsync($url, [
//                'verify' => false,
//            ])->then(
//                function ($response) use (&$responses, $url) {
//                    $responses[$url] = json_decode($response->getBody());
////                    $responses[$url] = $response->getStatusCode();
//                },
//                function ($error) use ($url) {
//                    Log::info("{$error} in url: {$url}");
//                }
//            );
//        }


//        for ($i = 1; $i <= 10; $i++) {
//            $promises[] = $client->getAsync("http://jsonplaceholder.typicode.com/posts/{$i}")->then(
//                function ($response) use (&$responses, $i) {
//                    $responses[$i] = json_decode($response->getBody());
//                }
//            );
//        }


        $responses = Http::pool(function (Pool $pool) {
            for ($i = 1; $i <= 10; $i++) {
                $pool->get("http://jsonplaceholder.typicode.com/posts/{$i}");
            }
        });

        $datas = [];
        foreach ($responses as $response) {
            $datas[] = $response->json();
        }


//        Utils::settle($promises)->wait();

        $configg = File::json('../config/websiteConfig.php');
        return response()->json([
            'success' => 'true',
            'message' => 'All Ok!',
            'data' => $datas,
            'config' => $configg,
        ], 200);
    }
}

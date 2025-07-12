<?php

namespace App\Services;

use App\Repositories\Website\WebsiteRepositoryInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebsiteService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected WebsiteRepositoryInterface $websiteRepository)
    {
    }


    public function createWebsite(array $data): array
    {
        return $this->websiteRepository->createWebsite([
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }


    public function getAvailableWebsites(): Collection
    {
        return $this->websiteRepository->getAvailableWebsites();
    }


    public function getUnAvailableWebsites(): Collection
    {
        return $this->websiteRepository->getUnAvailableWebsites();
    }


    public function getAllWebsites(): Collection
    {
        return $this->websiteRepository->getAllWebsites();
    }


    public function deleteWebsite(string $id): bool
    {
        return $this->websiteRepository->deleteWebsite($id);
    }


    public function updateIsActive(string $url, bool $status): void
    {
        $this->websiteRepository->updateIsActive($url, $status);
    }


    public function setAverageResponse(string $url): void
    {
        $client = new Client();
        $promises = [];
        $responses = [];
        $times = [];

        for ($i = 1; $i <= 10; $i++) {
            $startTime = time();
            $promises[] = $client->getAsync($url, [
                'verify' => false
            ])->then(
                function ($response) use (&$responses, $url, $startTime, &$times) {
                    $responses[] = $response->getStatusCode();
                    $endTime = time();
                    $times[] = $endTime - $startTime;
                },
                function ($error) use ($url) {
                    Log::info("{$error} in url: {$url}");
                }
            );
        }


        Utils::settle($promises)->wait();
        if ($times == null) {
            $this->websiteRepository->updateAverageResponseTime($url, 0);
            $this->websiteRepository->updateIsActive($url, false);
        } else {
            $averageTime = array_sum($times) / count($times);
            if ($averageTime < 1) {
                $averageTime = 1;
            }
            $this->websiteRepository->updateAverageResponseTime($url, round($averageTime));
        }
    }


    public function getAverageResponse(string $url): int
    {
        $client = new Client();
        $promises = [];
        $responses = [];
        $times = [];
        $failCount = 0;

        for ($i = 1; $i <= 10; $i++) {
            $startTime = time();
            $promises[] = $client->getAsync($url, [
                'verify' => false
            ])->then(
                function ($response) use (&$responses, $url, $startTime, &$times) {
                    $responses[] = $response->getStatusCode();
                    $endTime = time();
                    $times[] = $endTime - $startTime;
                },
                function ($error) use ($url, &$failCount) {
                    $failCount++;
                    Log::info("{$error} in url: {$url}");
                }
            );
        }


        Utils::settle($promises)->wait();
        Log::info("ali {$url} fail is {$failCount}");
        if ($failCount >= 5 || $responses == null) {
            return -1;
        }
        $averageTime = array_sum($times) / count($times);
        return round($averageTime);
    }
}

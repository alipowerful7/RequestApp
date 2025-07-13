<?php

namespace App\Services;

use App\Enums\CircuitBreaker;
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


    public function getAllWebsites(): Collection
    {
        return $this->websiteRepository->getAllWebsites();
    }


    public function deleteWebsite(string $id): void
    {
        $this->websiteRepository->deleteWebsite($id);
    }


    public function updateCircuitBreakerStatus(string $id, CircuitBreaker $status): void
    {
        $this->websiteRepository->updateCircuitBreakerStatus($id, $status);
    }
}

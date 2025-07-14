<?php

namespace App\Services;

use App\Enums\CircuitBreaker;
use App\Repositories\Website\WebsiteRepositoryInterface;
use Illuminate\Support\Collection;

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


    public function updateFailureCount(int $id, int $failNumber): void
    {
        $this->websiteRepository->updateFailureCount($id, $failNumber);
    }


    public function updateCircuitBreakerOpenTime(int $id, ?int $time): void
    {
        $this->websiteRepository->updateCircuitBreakerOpenTime($id, $time);
    }
}

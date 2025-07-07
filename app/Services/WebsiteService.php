<?php

namespace App\Services;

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


    public function deleteWebsite(string $id): bool
    {
        return $this->websiteRepository->deleteWebsite($id);
    }


    public function getAverageResponse(string $url): int
    {

    }
}

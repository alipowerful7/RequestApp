<?php

namespace App\Services;

use App\Repositories\Website\WebsiteRepositoryInterface;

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
}

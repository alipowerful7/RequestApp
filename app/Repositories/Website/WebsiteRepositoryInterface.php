<?php namespace App\Repositories\Website;


use App\Enums\CircuitBreaker;
use Illuminate\Support\Collection;

interface WebsiteRepositoryInterface
{
    public function createWebsite(array $data): array;


    public function getAllWebsites(): Collection;


    public function deleteWebsite(string $id): void;


    public function updateCircuitBreakerStatus(string $id, CircuitBreaker $status): void;
}

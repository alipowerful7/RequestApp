<?php namespace App\Repositories\Website;


use App\Enums\CircuitBreaker;
use Illuminate\Support\Collection;

interface WebsiteRepositoryInterface
{
    public function createWebsite(array $data): array;


    public function getAllWebsites(): Collection;


    public function deleteWebsite(int $id): void;


    public function updateCircuitBreakerStatus(int $id, CircuitBreaker $status): void;


    public function updateFailureCount(int $id, int $failNumber): void;


    public function updateCircuitBreakerOpenTime(int $id, ?int $time): void;
}

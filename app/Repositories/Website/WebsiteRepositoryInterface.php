<?php namespace App\Repositories\Website;


use Illuminate\Support\Collection;

interface WebsiteRepositoryInterface
{
    public function createWebsite(array $data): array;


    public function getAvailableWebsites(): Collection;


    public function getUnAvailableWebsites(): Collection;


    public function getAllWebsites(): Collection;


    public function deleteWebsite(string $id): bool;


    public function updateAverageResponseTime(string $url, int $averageResponseTime): void;


    public function updateIsActive(string $url, bool $status): void;
}

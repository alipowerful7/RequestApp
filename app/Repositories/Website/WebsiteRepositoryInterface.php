<?php namespace App\Repositories\Website;


interface WebsiteRepositoryInterface
{
    public function createWebsite(array $data): array;


    public function getAllWebsites(): array;


    public function deleteWebsite(string $id): bool;
}

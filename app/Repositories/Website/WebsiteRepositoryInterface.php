<?php namespace App\Repositories\Website;


use Illuminate\Support\Collection;

interface WebsiteRepositoryInterface
{
    public function createWebsite(array $data): array;


    public function getAllWebsites(): Collection;


    public function deleteWebsite(string $id): bool;
}

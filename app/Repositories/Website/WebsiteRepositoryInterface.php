<?php namespace App\Repositories\Website;


interface WebsiteRepositoryInterface
{
    public function createWebsite(array $data): array;
}

<?php namespace App\Repositories\Website;


use App\Models\Website;

class WebsiteRepository implements WebsiteRepositoryInterface
{
    public function __construct(protected Website $websiteModel)
    {
    }

    public function createWebsite(array $data): array
    {
        $this->websiteModel->create([
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return array(
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        );
    }
}

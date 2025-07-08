<?php namespace App\Repositories\Website;


use App\Models\Website;
use Illuminate\Support\Collection;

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

    public function getAvailableWebsites(): Collection
    {
        return $this->websiteModel->where('is_active', true)->get();
    }

    public function deleteWebsite(string $id): bool
    {
        return $this->websiteModel->where('id', $id)->delete();
    }

    public function updateAverageResponseTime(string $url, int $averageResponseTime): void
    {
        $this->websiteModel->where('url', $url)->update([
            'average_response_time' => $averageResponseTime,
            'updated_at' => now(),
        ]);
    }

    public function getUnAvailableWebsites(): Collection
    {
        return $this->websiteModel->where('is_active', false)->get();
    }

    public function getAllWebsites(): Collection
    {
        return $this->websiteModel->get();
    }

    public function updateIsActive(string $url, bool $status): void
    {
        $this->websiteModel->where('url', $url)->update([
            'is_active' => $status,
            'updated_at' => now(),
        ]);
    }
}

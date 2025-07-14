<?php namespace App\Repositories\Website;


use App\Enums\CircuitBreaker;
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

    public function deleteWebsite(int $id): void
    {
        $this->websiteModel->where('id', $id)->delete();
    }

    public function getAllWebsites(): Collection
    {
        return $this->websiteModel->get();
    }

    public function updateCircuitBreakerStatus(int $id, CircuitBreaker $status): void
    {
        $this->websiteModel->where('id', $id)->update([
            'circuit_breaker_status' => $status->value,
        ]);
    }

    public function updateFailureCount(int $id, int $failNumber): void
    {
        $this->websiteModel->where('id', $id)->update([
            'failure_count' => $failNumber,
        ]);
    }

    public function updateCircuitBreakerOpenTime(int $id, ?int $time): void
    {
        $this->websiteModel->where('id', $id)->update([
            'circuit_breaker_open_time' => $time,
        ]);
    }
}

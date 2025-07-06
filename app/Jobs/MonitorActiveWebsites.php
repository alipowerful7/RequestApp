<?php

namespace App\Jobs;

use App\Models\Website;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class MonitorActiveWebsites implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("🔁 شروع بررسی سایت‌های فعال");

        $websites = Website::where('is_active', true)->get();

        if ($websites->isEmpty()) {
            Log::warning("⚠️ هیچ سایت فعالی برای بررسی وجود ندارد.");
            return;
        }

        $client = new Client(['verify' => false]);
        $promises = [];

        foreach ($websites as $website) {
            $url = $website->url;
            $average = $website->average_response_time ?? 0;
            $threshold = $average + 10000; // 10 ثانیه بیشتر از میانگین

            $start = microtime(true);
            Log::info("🌐 بررسی سایت: {$url} (avg={$average}ms)");

            $promises[] = $client->getAsync($url)
                ->then(
                    function () use ($website, $url, $start, $threshold) {
                        $duration = round((microtime(true) - $start) * 1000); // ms
                        Log::info("✅ پاسخ دریافت شد از {$url} در {$duration}ms");

                        if ($duration > $threshold) {
                            $website->update(['is_active' => false]);
                            Log::warning("⛔ سایت {$url} کند بود (took {$duration}ms > {$threshold}ms) → غیرفعال شد.");
                        }
                    },
                    function ($error) use ($website, $url) {
                        $website->update(['is_active' => false]);
                        Log::error("❌ خطا در درخواست به {$url}: " . $error->getMessage() . " → سایت غیرفعال شد.");
                    }
                );
        }

        Utils::settle($promises)->wait();

        Log::info("✅ بررسی سایت‌ها به پایان رسید.");
    }
}

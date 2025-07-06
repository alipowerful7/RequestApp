<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Website;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Facades\Log;

class MonitorDeActiveWebsites implements ShouldQueue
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
        Log::info("🔄 شروع بررسی سایت‌های غیرفعال برای فعال‌سازی");

        // گرفتن سایت‌های غیر فعال
        $websites = Website::where('is_active', false)->get();

        if ($websites->isEmpty()) {
            Log::warning("⚠️ هیچ سایت غیرفعالی برای بررسی وجود ندارد.");
            return;
        }

        $client = new Client(['verify' => false]);
        $promises = [];

        foreach ($websites as $website) {
            $url = $website->url;
            $average = $website->average_response_time ?? 0;
            $threshold = $average + 1000; // 1 ثانیه بیشتر یا برابر یا کمتر

            $start = microtime(true);
            Log::info("🌐 بررسی سایت غیرفعال: {$url} (avg={$average}ms)");

            $promises[] = $client->getAsync($url)
                ->then(
                    function () use ($website, $url, $start, $threshold) {
                        $duration = round((microtime(true) - $start) * 1000); // میلی‌ثانیه
                        Log::info("✅ پاسخ دریافت شد از {$url} در {$duration}ms");

                        // اگر زمان پاسخ کمتر یا برابر با آستانه بود سایت فعال شود
                        if ($duration <= $threshold) {
                            $website->update(['is_active' => true]);
                            Log::info("✅ سایت {$url} فعال شد (took {$duration}ms <= {$threshold}ms).");
                        } else {
                            Log::info("ℹ️ سایت {$url} همچنان غیرفعال باقی ماند (took {$duration}ms > {$threshold}ms).");
                        }
                    },
                    function ($error) use ($website, $url) {
                        Log::error("❌ خطا در درخواست به {$url}: " . $error->getMessage() . " → سایت همچنان غیرفعال باقی ماند.");
                    }
                );
        }

        Utils::settle($promises)->wait();

        Log::info("✅ بررسی سایت‌های غیرفعال به پایان رسید.");
    }
}

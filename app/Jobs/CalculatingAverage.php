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

class CalculatingAverage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected array $websiteData)
    {
    }

    public function handle(): void
    {
        $url = $this->websiteData['url'] ?? null;

        if (!$url) {
            Log::error("❌ URL در داده‌ی سایت وجود ندارد.");
            return;
        }

        Log::info("🚀 شروع job برای سایت با URL: " . $url);

        $website = Website::where('url', $url)->first();

        if (!$website) {
            Log::error("⛔ سایت با URL {$url} در دیتابیس پیدا نشد.");
            return;
        }

        $client = new Client(['verify' => false]);
        $promises = [];
        $responseTimes = [];

        for ($i = 0; $i < 20; $i++) {
            $start = microtime(true);
            Log::info("➡️ درخواست شماره {$i} به {$url}");

            $promises[] = $client->getAsync($url)
                ->then(
                    function () use (&$responseTimes, $start, $i) {
                        $duration = round((microtime(true) - $start) * 1000);
                        $responseTimes[] = $duration;
                        Log::info("✅ پاسخ شماره {$i} در {$duration}ms");
                    },
                    function ($error) use (&$responseTimes, $start, $i) {
                        $duration = round((microtime(true) - $start) * 1000);
                        $responseTimes[] = $duration;
                        Log::warning("❌ خطا در درخواست شماره {$i}: {$error->getMessage()} (مدت {$duration}ms)");
                    }
                );
        }

        Utils::settle($promises)->wait();

        if (count($responseTimes) > 0) {
            $avg = round(array_sum($responseTimes) / count($responseTimes));
            Log::info("📊 میانگین پاسخ برای {$url} = {$avg}ms");

            $website->update([
                'average_response_time' => $avg,
            ]);

            Log::info("✅ میانگین ذخیره شد در سایت ID {$website->id}");
        } else {
            Log::error("⛔ هیچ پاسخی دریافت نشد برای سایت: {$url}");
        }
    }
}

<?php

use App\Models\Website;
use App\Repositories\Website\WebsiteRepository;
use App\Services\WebsiteService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    // Checks active sites and inactivates them if necessary
    ->withSchedule(function (Schedule $schedule) {
        $schedule->call(function () {
//            $websiteService = new WebsiteService(new WebsiteRepository(new Website()));
            $websiteService = app()->make(WebsiteService::class);
            $websites = $websiteService->getAvailableWebsites();
            foreach ($websites as $website) {
                $url = $website->url;
                $averageResponseTime = $websiteService->getAverageResponse($url);
                if ($averageResponseTime == -1) {
                    $websiteService->updateIsActive($url, false);
                } else if ($averageResponseTime > ($website->average_response_time + 5)) {
                    $websiteService->updateIsActive($url, false);
                }
            }
        })->everyMinute();
    })
    // Checks inactive sites and activates them if necessary
    ->withSchedule(function (Schedule $schedule) {
        $schedule->call(function () {
//            $websiteService = new WebsiteService(new WebsiteRepository(new Website()));
            $websiteService = app()->make(WebsiteService::class);
            $websites = $websiteService->getUnAvailableWebsites();
            foreach ($websites as $website) {
                $url = $website->url;
                $averageResponseTime = $websiteService->getAverageResponse($url);
                if ($averageResponseTime == -1) {
                    //
                } else if ($averageResponseTime <= ($website->average_response_time + 5)) {
                    $websiteService->updateIsActive($url, true);
                }
            }
        })->everyMinute();
    })
    // Update Average Response Time
    ->withSchedule(function (Schedule $schedule) {
        $schedule->call(function () {
//            $websiteService = new WebsiteService(new WebsiteRepository(new Website()));
            $websiteService = app()->make(WebsiteService::class);
            $websites = $websiteService->getAllWebsites();
            foreach ($websites as $website) {
                $url = $website->url;
                $websiteService->setAverageResponse($url);
            }
        })->everyMinute();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

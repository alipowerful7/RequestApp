<?php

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
            $websites = $this->websiteService->getAvailableWebsites();
            foreach ($websites as $website) {
                $url = $website->url;
                $averageResponseTime = $this->websiteService->getAverageResponse($url);
                if ($averageResponseTime > ($website->average_response_time + 5)) {
                    $this->websiteService->updateIsActive($url, false);
                }
            }
        })->everyMinute();
    })
    // Checks inactive sites and activates them if necessary
    ->withSchedule(function (Schedule $schedule) {
        $schedule->call(function () {
            $websites = $this->websiteService->getUnAvailableWebsites();
            foreach ($websites as $website) {
                $url = $website->url;
                $averageResponseTime = $this->websiteService->getAverageResponse($url);
                if ($averageResponseTime + 5 < $website->average_response_time) {
                    $this->websiteService->updateIsActive($url, true);
                }
            }
        })->everyMinute();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

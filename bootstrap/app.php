<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use App\Models\ScheduledJob;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'validate.token' => \App\Http\Middleware\ValidateTokenMiddleware::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('gmb:automate')
            ->everyMinute()
            ->when(function () {
                $jobName = 'gmb:automate';

                // Fetch or create DB record
                $job = ScheduledJob::firstOrCreate(
                    ['job_name' => $jobName],
                    ['next_run' => now()->addDays(3)->setTime(rand(0, 23), rand(0, 59))]
                );

                // If it’s time, run and schedule next time
                if (now()->greaterThanOrEqualTo($job->next_run)) {
                    $job->update([
                        'next_run' => now()->addDays(3)->setTime(rand(0, 23), rand(0, 59)),
                    ]);
                    return true; // run command
                }

                return false; // not yet
            })
            ->onOneServer()
            ->withoutOverlapping();

        /**
         * 2️⃣ Add your recurring payment renew command
         */
        $schedule->command('subscriptions:renew')
            ->everyMinute() // for testing; use ->daily() or ->hourly() in production
            ->withoutOverlapping()
            ->onOneServer();

        // Local Citations Queue Worker
        $schedule->command('queue:work --queue=local-citations --stop-when-empty --max-time=50')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground();    
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

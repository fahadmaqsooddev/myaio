<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\DataForSeoService;
use App\Services\SeoReviewToolsService;
use App\Services\OpenAiService;
use App\Services\ContentQualityService;
use App\Services\KeywordResearchService;
use App\Services\SerpstatService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register content quality services
        $this->app->singleton(DataForSeoService::class);
        $this->app->singleton(SeoReviewToolsService::class);
        $this->app->singleton(OpenAiService::class);
        $this->app->singleton(ContentQualityService::class);

        // Register keyword research services
        $this->app->singleton(SerpstatService::class);
        $this->app->singleton(KeywordResearchService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

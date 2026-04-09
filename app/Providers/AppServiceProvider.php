<?php

namespace App\Providers;

use App\Quiz\Evaluation\EvaluatorFactory;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        // Bind EvaluatorFactory as a singleton so the evaluators array
        // is built only once per request.
        $this->app->singleton(EvaluatorFactory::class, fn () => new EvaluatorFactory());
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        //
    }
}

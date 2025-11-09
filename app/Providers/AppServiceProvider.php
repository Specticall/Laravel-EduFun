<?php

namespace App\Providers;

use App\Models\Course;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer("layout.navbar", function($view) {
          $categories = Course::select("category")
            ->distinct()
            ->get();

            $categoryList = $categories->map(function($c) {
            return $c->category;
          })->toArray();

          $view->with("categoryList", $categoryList);
        });
    }
}

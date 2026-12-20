<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useTailwind();

        View::composer('layouts.public', function ($view): void {
            if (! array_key_exists('setting', $view->getData()) && Schema::hasTable('settings')) {
                $view->with('setting', Setting::current());
            }
        });
    }
}

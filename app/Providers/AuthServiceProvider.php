<?php

namespace App\Providers;

use App\Models\Gallery;
use App\Models\Official;
use App\Models\Post;
use App\Models\Potential;
use App\Models\Setting;
use App\Models\Umkm;
use App\Models\User;
use App\Policies\GalleryPolicy;
use App\Policies\OfficialPolicy;
use App\Policies\PostPolicy;
use App\Policies\PotentialPolicy;
use App\Policies\SettingPolicy;
use App\Policies\UmkmPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Setting::class => SettingPolicy::class,
        Official::class => OfficialPolicy::class,
        Potential::class => PotentialPolicy::class,
        Umkm::class => UmkmPolicy::class,
        Post::class => PostPolicy::class,
        Gallery::class => GalleryPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}

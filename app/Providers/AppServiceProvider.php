<?php

namespace App\Providers;

use App\Enums\RoleSlug;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\IssueReport;
use App\Models\Kit;
use App\Models\Reservation;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\User;
use App\Policies\CategoryPolicy;
use App\Policies\EquipmentPolicy;
use App\Policies\IssueReportPolicy;
use App\Policies\KitPolicy;
use App\Policies\ReservationPolicy;
use App\Policies\SectorPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Equipment::class => EquipmentPolicy::class,
        Kit::class => KitPolicy::class,
        Reservation::class => ReservationPolicy::class,
        User::class => UserPolicy::class,
        IssueReport::class => IssueReportPolicy::class,
        Category::class => CategoryPolicy::class,
        Sector::class => SectorPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Protecao contra N+1 queries e mass assignment silencioso (exceto producao)
        Model::preventLazyLoading(!app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(!app()->isProduction());

        Relation::morphMap([
            Reservation::RESERVABLE_EQUIPMENT => Equipment::class,
            Reservation::RESERVABLE_KIT => Kit::class,
        ]);

        Schema::defaultStringLength(191);
        Paginator::useBootstrapFour();

        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }

        Gate::define('access-user', function (User $user) {
            return $user->role?->slug === RoleSlug::User;
        });

        Gate::define('access-admin', function (User $user) {
            return in_array($user->role?->slug, [RoleSlug::Admin, RoleSlug::Root], true);
        });

        Gate::define('access-gestor', function (User $user) {
            return $user->role?->slug === RoleSlug::Gestor;
        });

        Gate::define('access-root', function (User $user) {
            return $user->role?->slug === RoleSlug::Root;
        });

        Gate::define('manage-users', function (User $user) {
            return $user->isRoot();
        });

        Gate::define('view-logs', function (User $user) {
            return $user->isRoot();
        });

        Gate::define('manage-settings', function (User $user) {
            return $user->isRoot();
        });

        RateLimiter::for('admin-actions', function (Request $request) {
            return Limit::perMinute(45)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('deploy-webhook', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        $isApp = false;
        $siteName = config('app.name');
        $siteDescription = config('app.description');
        $contactEmail = config('app.contact_email');

        try {
            $siteName = Setting::get('site_name', $siteName);
            $siteDescription = Setting::get('site_description', $siteDescription);
            $contactEmail = Setting::get('contact_email', $contactEmail);
            $isApp = str_contains((string) request()->userAgent(), 'SetConApp');
        } catch (\Exception) {
            // Tabela settings pode nao existir durante migrations e testes
        }

        View::share('siteName', $siteName);
        View::share('siteDescription', $siteDescription);
        View::share('contactEmail', $contactEmail);
        View::share('isApp', $isApp);

        config([
            'app.name' => $siteName,
            'adminlte.title' => $siteName,
            'adminlte.title_postfix' => ' | ' . $siteName,
        ]);
    }
}

<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Message;
use App\Support\Seo;
use App\Support\SiteContent;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(Seo::class);

        // Never let one request's metadata leak into the next in long-running processes.
        Event::listen(RequestHandled::class, fn () => $this->app->forgetInstance(Seo::class));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        // Re-run the admin check on every Livewire update request coming from an
        // admin page, not just on the initial page load.
        Livewire::addPersistentMiddleware([EnsureUserIsAdmin::class]);

        View::composer('partials.shop-footer', function ($view): void {
            $view->with('footerDescription', SiteContent::get('footer_description', 'Your trusted online destination for genuine electronics, gadgets and accessories in Kenya.'));
            $view->with('contactPhone', SiteContent::get('contact_phone', config('shop.contact_phone')));
            $view->with('footerHours', SiteContent::get('footer_hours', 'Mon - Sat, 8am - 6pm'));
            $view->with('footerWeAcceptText', SiteContent::get('footer_we_accept_text', 'Secure payments powered by Paystack'));
            $view->with('footerCopyrightText', SiteContent::get('footer_copyright_text', '© {year} {store}. All rights reserved.'));
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('unreadMessagesCount', Message::query()->unread()->count());
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        if (app()->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}

<?php

namespace Modules\Events\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Illuminate\Support\Facades\Gate;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Attachment;
use Modules\Events\Models\Comment;
use Modules\Events\Models\Event;
use Modules\Events\Models\Report;
use Modules\Events\Observers\AuditableObserver;
use Modules\Events\Observers\EventObserver;
use Modules\Events\Policies\AttachmentPolicy;
use Modules\Events\Policies\CommentPolicy;
use Modules\Events\Policies\EventPolicy;
use Modules\Events\Policies\ReportPolicy;
use Modules\Registrations\Models\Registration;

class EventsServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Events';

    protected string $nameLower = 'events';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        Gate::policy(Event::class,      EventPolicy::class);
        Gate::policy(Comment::class,    CommentPolicy::class);
        Gate::policy(Attachment::class, AttachmentPolicy::class);
        Gate::policy(Report::class,     ReportPolicy::class);

        Event::observe(EventObserver::class);
        Event::observe(AuditableObserver::class);
        Registration::observe(AuditableObserver::class);
        Community::observe(AuditableObserver::class);
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        $this->registerBladeDirectives();
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->bind(
            \Modules\Events\Contracts\EventServiceInterface::class,
            \Modules\Events\Services\EventService::class
        );

        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        $this->commands([
            \Modules\Events\Console\MarkEventsEnded::class,
        ]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        $this->app->booted(function () {
            $schedule = $this->app->make(\Illuminate\Console\Scheduling\Schedule::class);

            $schedule->command('events:mark-ended')
                ->hourly()
                ->withoutOverlapping();
        });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->nameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->nameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->name, 'lang'), $this->nameLower);
            $this->loadJsonTranslationsFrom(module_path($this->name, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $relativeConfigPath = config('modules.paths.generator.config.path');
        $configPath = module_path($this->name, $relativeConfigPath);

        if (is_dir($configPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($configPath));

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $relativePath = str_replace($configPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $configKey = $this->nameLower . '.' . str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $relativePath);
                    $key = ($relativePath === 'config.php') ? $this->nameLower : $configKey;

                    $this->publishes([$file->getPathname() => config_path($relativePath)], 'config');
                    $this->mergeConfigFrom($file->getPathname(), $key);
                }
            }
        }
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->nameLower);
        $sourcePath = module_path($this->name, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->nameLower);

        Blade::componentNamespace('Modules\\Events\\View\\Components', $this->nameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function registerBladeDirectives(): void
    {
        Blade::directive('datetime', function ($expression) {
            return "<?php echo e(\Illuminate\Support\Carbon::parse($expression)->setTimezone('Asia/Damascus')->translatedFormat('l، j F Y - g:i A')); ?>";
        });

        Blade::directive('seats', function ($expression) {
            return "<?php
                \$_confirmed = ($expression)->registrations()->whereIn('status', ['confirmed', 'attended'])->count();
                \$_remaining = max(0, ($expression)->capacity - \$_confirmed);
                echo e(\$_remaining > 0 ? 'المقاعد المتبقية: ' . \$_remaining : 'لا توجد مقاعد متاحة');
                unset(\$_confirmed, \$_remaining);
            ?>";
        });

        Blade::if('organizer', function (Community $community) {
            $user = auth()->user();
            if (! $user) {
                return false;
            }
            return CommunityMembership::where('community_id', $community->id)
                ->where('user_id', $user->id)
                ->where('role', 'organizer')
                ->where('status', 'active')
                ->exists();
        });
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->nameLower)) {
                $paths[] = $path.'/modules/'.$this->nameLower;
            }
        }

        return $paths;
    }
}

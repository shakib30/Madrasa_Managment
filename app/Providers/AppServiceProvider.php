<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\Notice;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Set locale from session (F20: Multi-language support)
        if (session('locale')) {
            app()->setLocale(session('locale'));
        }

        View::composer('*', function ($view) {
            // Share settings globally if not already shared
            if (!View::shared('settings')) {
                try {
                    $settings = \App\Models\Setting::getAll();
                    View::share('settings', $settings);
                } catch (\Exception $e) {
                    View::share('settings', []);
                }
            }
        });



        // Share notification counts with admin layout
        View::composer('layouts.admin', function ($view) {
            $unreadMessageCount = 0;
            $newNoticeCount = 0;

            if (Auth::check()) {
                $userId = Auth::id();

                // Unread messages count
                $unreadMessageCount = Message::where('receiver_id', $userId)
                    ->whereNull('read_at')
                    ->count();

                // New notices (last 7 days)
                $newNoticeCount = Notice::where('published_at', '>=', now()->subDays(7))
                    ->where(function ($q) {
                        $q->where('audience', 'all')
                            ->orWhere('audience', 'teacher')
                            ->orWhere('audience', 'staff');
                    })
                    ->count();
            }

            $view->with('unreadMessageCount', $unreadMessageCount);
            $view->with('newNoticeCount', $newNoticeCount);
        });
    }
}

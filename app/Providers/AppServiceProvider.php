<?php

namespace App\Providers;

use App\Models\MemberCard;
use App\Models\Student;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // English: Share live rail totals with the common layout.
        // Bahasa Indonesia: Bagikan total kartu aktif dan jumlah siswa ke layout bersama.
        View::composer('layouts.app', function ($view) {
            $view->with([
                'railTotalStudents' => Student::count(),
                'railActiveCards' => MemberCard::where('status', 'active')->count(),
            ]);
        });
    }
}

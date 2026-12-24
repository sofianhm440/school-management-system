<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Student;
use App\Observers\AuditLogObserver;
use App\Models\Teacher;
use App\Models\Invoice;
use App\Models\Applicant;
use App\Models\InventoryItem;
use App\Models\User;
use App\Models\AuditLog;
use App\Policies\AuditLogPolicy;
use Illuminate\Support\Facades\Gate;
use App\Models\StudentAttedance;
use App\Policies\StudentAttendancePolicy;
use Illuminate\Support\Facades\URL;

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
        Student::observe(AuditLogObserver::class);
        Teacher::observe(AuditLogObserver::class);
        Invoice::observe(AuditLogObserver::class);
        Applicant::observe(AuditLogObserver::class);
        InventoryItem::observe(AuditLogObserver::class);
        User::observe(AuditLogObserver::class);

        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Gate::policy(StudentAttedance::class, StudentAttendancePolicy::class);

        if (app()->environment('production')) {
        URL::forceScheme('https');
    }
    }
}
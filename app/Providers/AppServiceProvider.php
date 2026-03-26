<?php

namespace App\Providers;

use App\Repositories\Contracts\MeetingRoleRepository;
use App\Repositories\Contracts\PersonRepository;
use App\Repositories\Contracts\PersonRestrictionRepository;
use App\Repositories\Contracts\ScheduleRepository;
use App\Repositories\EloquentMeetingRoleRepository;
use App\Repositories\EloquentPersonRepository;
use App\Repositories\EloquentPersonRestrictionRepository;
use App\Repositories\EloquentScheduleRepository;
use App\Rules\AvoidRecentParticipantsRule;
use App\Rules\EligibilityRule;
use App\Rules\PersonMeetingRoleBlockRule;
use App\Rules\RestrictionRule;
use App\Rules\RotationRule;
use App\Services\ScaleGeneratorService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PersonRepository::class, EloquentPersonRepository::class);
        $this->app->bind(MeetingRoleRepository::class, EloquentMeetingRoleRepository::class);
        $this->app->bind(ScheduleRepository::class, EloquentScheduleRepository::class);
        $this->app->bind(PersonRestrictionRepository::class, EloquentPersonRestrictionRepository::class);

        $this->app->bind(ScaleGeneratorService::class, function ($app) {
            return new ScaleGeneratorService(
                $app->make(MeetingRoleRepository::class),
                $app->make(PersonRepository::class),
                $app->make(ScheduleRepository::class),
                [
                    $app->make(EligibilityRule::class),
                    $app->make(PersonMeetingRoleBlockRule::class),
                    $app->make(RestrictionRule::class),
                    $app->make(RotationRule::class),
                    $app->make(AvoidRecentParticipantsRule::class),
                ],
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

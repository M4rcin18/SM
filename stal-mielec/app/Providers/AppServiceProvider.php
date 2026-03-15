<?php

namespace App\Providers;

use App\Models\Club;
use App\Models\Coach;
use App\Models\Competition;
use App\Models\FootballMatch;
use App\Models\Player;
use App\Models\Season;
use App\Policies\ClubPolicy;
use App\Policies\CoachPolicy;
use App\Policies\CompetitionPolicy;
use App\Policies\FootballMatchPolicy;
use App\Policies\PlayerPolicy;
use App\Policies\SeasonPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Services\PlayerStatisticsService::class);
        $this->app->bind(\App\Services\LeagueTableService::class);
        $this->app->bind(\App\Services\CoachStatisticsService::class);
        $this->app->bind(\App\Services\HeadToHeadService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(FootballMatch::class, FootballMatchPolicy::class);
        Gate::policy(Player::class, PlayerPolicy::class);
        Gate::policy(Coach::class, CoachPolicy::class);
        Gate::policy(Club::class, ClubPolicy::class);
        Gate::policy(Season::class, SeasonPolicy::class);
        Gate::policy(Competition::class, CompetitionPolicy::class);

        Gate::define('admin-only', fn($user) => $user->role === 'admin');
    }
}

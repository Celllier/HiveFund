<?php

namespace App\Providers;

use App\Models\Organization;
use App\Policies\OrganizationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Campaign;
use App\Policies\CampaignPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Campaign::class => CampaignPolicy::class,
        Report::class => ReportPolicy::class,
        Organization::class => OrganizationPolicy::class,
        Comment::class => CommentPolicy::class,
        User::class => UserPolicy::class,
    ];


    public function boot(): void
    {
        $this->registerPolicies();
    }
}

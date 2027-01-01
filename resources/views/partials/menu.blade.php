<style>
    .c-sidebar .c-sidebar-nav-icon { flex: 0 0 36px !important; }
    .c-sidebar .c-sidebar-nav-link .badge { margin-right: 1rem; }
</style>
<div id="sidebar" class="c-sidebar c-sidebar-fixed c-sidebar-lg-show">

    <div class="c-sidebar-brand d-md-down-none">
        <a class="c-sidebar-brand-full" href="{{ route("admin.home") }}">
            <img class="asp-logo" src="/images/logo-asp.png">
        </a>
    </div>

    <ul class="c-sidebar-nav">
        <li class="c-sidebar-nav-item">
            <a href="{{ route("admin.home") }}" class="c-sidebar-nav-link">
                <i class="c-sidebar-nav-icon fas fa-fw fa-tachometer-alt">

                </i>
                {{ trans('global.dashboard') }}
            </a>
        </li>
        @can('business_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/companies*") ? "c-show" : "" }} {{ request()->is("admin/injury-offices*") ? "c-show" : "" }} {{ request()->is("admin/expertise-offices*") ? "c-show" : "" }} {{ request()->is("admin/recovery-offices*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.business.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('company_access')
                        <li class="c-sidebar-nav-item nav-item-create">
                            <a href="{{ route("admin.companies.create") }}" class="c-sidebar-nav-link {{ request()->is("admin/claims/create", '') ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.company.title') }} aanmaken
                            </a>
                        </li>
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.companies.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/companies") || request()->is("admin/companies/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.business.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('academy_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/academy*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-graduation-cap c-sidebar-nav-icon">

                    </i>
                    Academy
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.academy.overview") }}" class="c-sidebar-nav-link {{ request()->routeIs("admin.academy.overview") || request()->routeIs("admin.academy.mail.*") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-tasks c-sidebar-nav-icon">

                            </i>
                            <span style="flex:1;overflow:hidden;text-overflow:ellipsis;">Overzicht</span>
                            @if(!empty($academyOverdueCount))
                                <span class="badge badge-pill badge-danger" style="margin-left:auto;flex-shrink:0;align-self:center;font-size:0.7rem;">{{ $academyOverdueCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.academy.employers.index") }}" class="c-sidebar-nav-link {{ request()->routeIs("admin.academy.employers.*") || request()->routeIs("admin.academy.driver-cards.*") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                            </i>
                            Werkgevers
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.academy.trainings.index") }}" class="c-sidebar-nav-link {{ request()->routeIs("admin.academy.trainings.*") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-chalkboard-teacher c-sidebar-nav-icon">

                            </i>
                            Trainingen
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.academy.catalog.index") }}" class="c-sidebar-nav-link {{ request()->routeIs("admin.academy.catalog.*") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-book c-sidebar-nav-icon">

                            </i>
                            Catalogus
                        </a>
                    </li>
                </ul>
            </li>
        @endcan
        @can('contact_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/contacts/*") ? "c-show" : "" }} {{ request()->is("admin/injury-offices*") ? "c-show" : "" }} {{ request()->is("admin/expertise-offices*") ? "c-show" : "" }} {{ request()->is("admin/recovery-offices*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.contact.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item nav-item-create">
                        <a href="{{ route("admin.contacts.create") }}" class="c-sidebar-nav-link {{ request()->is("admin/claims/create", '') ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                            </i>
                            Contact aanmaken
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.contacts.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/contacts") || request()->is("admin/contacts/*") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-user-tie c-sidebar-nav-icon">

                            </i>
                            {{ trans('cruds.contact.title') }}
                        </a>
                    </li>
                </ul>
            </li>
        @endcan
        @can('claim_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/claims*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-address-book c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.claim.title') }}s
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('claim_access')
                        <li class="c-sidebar-nav-item nav-item-create">
                            <a href="{{ route("admin.claims.create") }}" class="c-sidebar-nav-link {{ request()->is("admin/claims/create", '') ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.claim.title') }} aanmaken
                            </a>
                        </li>                       
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.claims.open") }}" class="c-sidebar-nav-link {{ request()->is("openclaims", '') ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                                </i>
                                <span style="flex:1;overflow:hidden;text-overflow:ellipsis;"> Open {{ trans('cruds.claim.title') }}s</span>
                                @if(!empty($openClaimsCount))
                                    <span class="badge badge-pill badge-warning" style="margin-left:auto;flex-shrink:0;align-self:center;font-size:0.7rem;">{{ $openClaimsCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.claims.concept") }}" class="c-sidebar-nav-link {{ request()->is("conceptclaims", '') ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-file-alt c-sidebar-nav-icon">

                                </i>
                                <span style="flex:1;overflow:hidden;text-overflow:ellipsis;"> Concept {{ trans('cruds.claim.title') }}s</span>
                                @if(!empty($conceptClaimsCount))
                                    <span class="badge badge-pill badge-secondary" style="margin-left:auto;flex-shrink:0;align-self:center;font-size:0.7rem;">{{ $conceptClaimsCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.claims.closed") }}" class="c-sidebar-nav-link {{ request()->is("closedclaims", '') ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                                </i>
                                 Gesloten {{ trans('cruds.claim.title') }}s
                            </a>
                        </li>
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.claims.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/claims", '') ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-building c-sidebar-nav-icon">

                                </i>
                                Alle {{ trans('cruds.claim.title') }}s
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('task_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.tasks.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/tasks") || request()->is("admin/tasks/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-tasks c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.task.title') }}
                </a>
            </li>
        @endcan
        @can('driver_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.drivers.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/drivers") || request()->is("admin/drivers/*") ? "c-active" : "" }}">
                    <i class="fa-fw far fa-address-card c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.driver.title') }}
                </a>
            </li>
        @endcan
        @can('vehicle_information_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/vehicles*") ? "c-show" : "" }} {{ request()->is("admin/vehicle-opposites*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-car c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.vehicleInformation.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('vehicle_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.vehicles.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/vehicles") || request()->is("admin/vehicles/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-car c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.vehicle.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('vehicle_opposite_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.vehicle-opposites.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/vehicle-opposites") || request()->is("admin/vehicle-opposites/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-taxi c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.vehicleOpposite.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('certificate_category_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route('admin.certificate-categories.index') }}" class="c-sidebar-nav-link {{ request()->is('admin/certificate-categories') || request()->is('admin/certificate-categories/*') ? 'c-active' : '' }}">
                                <i class="fa-fw fas fa-certificate c-sidebar-nav-icon"></i>
                                {{ trans('cruds.certificateCategory.title') ?? 'Certificate categories' }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('sla_access')
        <li class="c-sidebar-nav-item">
            <a href="{{ route("admin.sla.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/sla") || request()->is("admin/sla/*") ? "c-active" : "" }}">
                <i class="fa-fw fas fa-envelope c-sidebar-nav-icon">

                </i>
                {{ trans('cruds.sla.title') }}
            </a>
        </li>
        @endcan
        @can('user_management_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/permissions*") ? "c-show" : "" }} {{ request()->is("admin/roles*") ? "c-show" : "" }} {{ request()->is("admin/users*") ? "c-show" : "" }} {{ request()->is("admin/teams*") ? "c-show" : "" }} {{ request()->is("admin/audit-logs*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.userManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('permission_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.permissions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/permissions") || request()->is("admin/permissions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-unlock-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.permission.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('role_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.roles.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/roles") || request()->is("admin/roles/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.role.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.users.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/users") || request()->is("admin/users/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.user.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('team_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.teams.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/teams") || request()->is("admin/teams/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-users c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.team.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('audit_log_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.audit-logs.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/audit-logs") || request()->is("admin/audit-logs/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-file-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.auditLog.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('note_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.notes.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/notes") || request()->is("admin/notes/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-paperclip c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.note.title') }}
                </a>
            </li>
        @endcan
        @can('analytics_access')
            <li class="c-sidebar-nav-dropdown">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-folder c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.analytics.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.analytics") }}" class="c-sidebar-nav-link {{ request()->is("admin/analytics") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-chart-pie c-sidebar-nav-icon">
        
                            </i>
                            {{ trans('cruds.analytics.title_report') }} (beta)
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route("admin.invoices") }}" class="c-sidebar-nav-link {{ request()->is("admin/invoices") ? "c-active" : "" }}">
                            <i class="fa-fw fas fa-file c-sidebar-nav-icon">
        
                            </i>
                            {{ trans('cruds.invoices.title') }}
                        </a>
                    </li>
                        
                </ul>
          </li>
        @endcan
        @can('comment_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.comments.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/comments") || request()->is("admin/comments/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.comment.title') }}
                </a>
            </li>
        @endcan
        @if(\Illuminate\Support\Facades\Schema::hasColumn('teams', 'owner_id') && \App\Models\Team::where('owner_id', auth()->user()->id)->exists())
            <li class="c-sidebar-nav-item">
                <a class="{{ request()->is("admin/team-members") || request()->is("admin/team-members/*") ? "c-active" : "" }} c-sidebar-nav-link" href="{{ route("admin.team-members.index") }}">
                    <i class="c-sidebar-nav-icon fa-fw fa fa-users">
                    </i>
                    <span>{{ trans("global.team-members") }}</span>
                </a>
            </li>
        @endif
        @can('mail_template_access')
        <li class="c-sidebar-nav-dropdown {{ request()->is("admin/mail-templates") || request()->is("admin/mail-templates/*") ? "c-show" : "" }}">
            <a class="c-sidebar-nav-dropdown-toggle" href="#">
                <i class="fa-fw fas fa-envelope c-sidebar-nav-icon">

                </i>
                {{ trans('cruds.mailTemplates.title') }}
            </a>
            <ul class="c-sidebar-nav-dropdown-items">
                <li class="c-sidebar-nav-item">
                    <a href="{{ route("admin.mail-templates.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/mail-templates") && !request()->is("admin/mail-templates/triggers") ? "c-active" : "" }}">
                        <i class="fa-fw fas fa-list c-sidebar-nav-icon">
                        </i>
                        {{ trans('cruds.mailTemplates.title') }}
                    </a>
                </li>
                <li class="c-sidebar-nav-item">
                    <a href="{{ route("admin.mail-templates.triggers") }}" class="c-sidebar-nav-link {{ request()->is("admin/mail-templates/triggers") ? "c-active" : "" }}">
                        <i class="fa-fw fas fa-bolt c-sidebar-nav-icon">
                        </i>
                        {{ trans('cruds.superAdmin.triggers.title') }}
                    </a>
                </li>
            </ul>
        </li>
        @endcan

        @can('mailing_access')
        <li class="c-sidebar-nav-item">
            <a href="{{ route("admin.mailings.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/mailings") || request()->is("admin/mailings/*") ? "c-active" : "" }}">
                <i class="fa-fw fas fa-paper-plane c-sidebar-nav-icon">

                </i>
                {{ trans('cruds.mailings.title') }}
            </a>
        </li>
        @endcan
        
        @if(auth()->user()->isSuperAdmin)

            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.super-admin") }}" class="c-sidebar-nav-link {{ request()->is("admin/super-admin/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.superAdmin.title') }}
                </a>
            </li>

        @endif
    </ul>

</div>
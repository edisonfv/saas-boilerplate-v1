# Graph Report - saas-boilerplate-analysis-c0c09d  (2026-12-06)

## Corpus Check
- 419 files · ~136,894 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 3368 nodes · 6857 edges · 278 communities (171 shown, 39 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 112 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- HTTP Controllers & Config
- Tenant & User Models
- Requester Ticket & Slot Picker
- UI Badges, Pagination & KPIs
- Ticket Billing Enums
- Support Ticket Model
- Attachments & Images
- App Shell Branding
- Inertia & Wayfinder Skills
- Frontend Dev Dependencies
- SEO & Home Controllers
- Page Chrome Components
- Profile Photo Upload
- Appearance & Flash Toasts
- Ticket Status & Events
- Support Appointments
- Polymorphic Attachments
- Scheduled Subscription Changes
- Support Schedule Admin
- App Shell Navigation
- Support Availability Settings
- TypeScript Config
- Plans/Modules/Permissions Doc
- Tenant Header & Permissions
- DB Performance Rules
- Modules & Permissions Catalog
- Frontend Runtime Dependencies
- Module Activation Events
- Central Users & Auth
- Blade & Collections Rules
- Agent Guidelines (AGENTS.md)
- Subscription Enums
- Central Form Requests
- Password & Registration Requests
- Identity & Activation Enums
- Billing Period & UUID Keys
- SKILL
- RoleController
- AppointmentCancelled
- CLAUDE
- TenancyServiceProvider
- DatabaseSeeder
- routing
- architecture
- events notifications
- TenantEntitlements
- CacheTenancyBootstrapper
- events notifications
- migrations
- plans modules permissions
- ScheduleController
- SKILL
- queue jobs
- StoreLimitTypeRequest
- architecture
- queue jobs
- routing
- SKILL
- plans modules permissions
- CentralPermissionSyncer
- composer
- ModuleFactory
- blade views
- SyncTenantPermissions
- Imageable
- http client
- SKILL
- CLAUDE
- Subscription
- CLAUDE
- composer
- composer
- composer
- SKILL
- StoreTenantRequest
- SKILL
- EnsureTenantIsActive
- SetLocale
- CentralUserFactory
- UpdateProfilePhotoRequest
- SKILL
- error handling
- migrations
- security
- security
- LimitTypeController
- AppointmentBooked
- AppServiceProvider
- composer
- 0001 01 01 000001 create cache table
- WeeklyHoursEditor
- Index
- eloquent
- error handling
- AGENTS
- SupportTicketPresenter
- FeatureController
- SupportCalendar
- SKILL
- composer
- composer
- ModuleController
- package
- global.d
- SyncTenantModulePermissionsOnActivation
- LoginRequest
- style
- style
- SKILL
- StoreModuleRequest
- TenantLimitGuard
- package
- advanced queries
- queue jobs
- 0001 01 01 000000 create sessions table
- EventServiceProvider
- SecurityController
- package
- SKILL
- caching
- HandleInertiaRequests
- TicketReplied
- caching
- eloquent
- 2019 09 15 000010 create tenants table
- TimeField
- useAppearance
- caching
- blade views
- scheduling
- testing
- SupportLinks
- blade views
- db performance
- scheduling
- testing
- composer
- composer
- composer
- CentralServiceProvider
- collections
- caching
- collections
- mail
- collections
- http client
- mail
- validation
- useSidebar
- SKILL
- SKILL
- SKILL
- config
- TicketResolved
- CLAUDE
- config
- composer
- UpdateSupportSettingsRequest
- CentralLoginRequest
- package
- package
- package
- favicon
- SKILL
- SKILL
- SKILL
- InitializeTenancyOnTenantDomains
- Image
- PlanLimitPivot
- composer
- composer
- logging
- query 20260905 234652 determinar debilid
- StoreFeatureRequest
- UpdateBusinessHoursRequest
- StoreRoleRequest
- Index
- EnsureTenantHasFeature
- EnsureTenantHasModule
- HandleAppearance
- 2026 09 26 214346 use morph aliases for 
- 2026 09 26 214346 use morph aliases for 
- console
- StorePlanRequest
- StoreRoleRequest
- BookAppointmentRequest
- ReplySupportTicketRequest
- StoreBlackoutRequest
- StoreTimeEntryRequest
- UpdateTicketBillingRequest
- UpdateFeatureRequest
- UpdateLimitTypeRequest
- UpdatePlanRequest
- UpdateRoleRequest
- UpdateStaffRolesRequest
- StoreUserRequest
- RateTicketRequest
- Index
- Index
- modules
- eslint.config
- TenantAssetsTest
- .mcp
- apple touch icon
- artisan
- fortify
- pnpm workspace
- support
- vue shims.d
- static

## God Nodes (most connected - your core abstractions)
1. `Tenant` - 123 edges
2. `SupportTicket` - 121 edges
3. `CentralUser` - 78 edges
4. `User` - 74 edges
5. `SupportActor` - 55 edges
6. `SupportTicketManager` - 49 edges
7. `Role` - 48 edges
8. `TenantEntitlements` - 46 edges
9. `SupportAppointment` - 42 edges
10. `Controller` - 31 edges

## Surprising Connections (you probably didn't know these)
- `AGENTS.md Agent Guidelines` --semantically_similar_to--> `CLAUDE.md Project Guidelines`  [INFERRED] [semantically similar]
  AGENTS.md → CLAUDE.md
- `Commercial Catalog (Plan, Module, Feature, LimitType)` --semantically_similar_to--> `Central Catalog (plans, plan_prices, modules, features, limit_types, module_permissions)`  [INFERRED] [semantically similar]
  AGENTS.md → docs/architecture/plans-modules-permissions.md
- `Dual Independent ACL (central vs web guard)` --semantically_similar_to--> `Central ACL (CentralUser, central guard)`  [INFERRED] [semantically similar]
  AGENTS.md → docs/architecture/plans-modules-permissions.md
- `Dual Independent ACL (central vs web guard)` --semantically_similar_to--> `Tenant ACL (Spatie in tenant DB, web guard)`  [INFERRED] [semantically similar]
  AGENTS.md → docs/architecture/plans-modules-permissions.md
- `thirtyMinuteType()` --calls--> `SupportAttendanceType`  [EXTRACTED]
  tests/Feature/Support/SupportSchedulingTest.php → app/Models/SupportAttendanceType.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Dispatch side effects after DB transaction commits** — _agents_skills_laravel_best_practices_rules_events_notifications_shoulddispatchaftercommit, _agents_skills_laravel_best_practices_rules_events_notifications_notification_aftercommit, _agents_skills_laravel_best_practices_rules_mail_mailable_aftercommit [INFERRED 0.85]
- **N+1 query prevention** — agents_skills_laravel_best_practices_rules_db_performance_always_eager_load_relationships, agents_skills_laravel_best_practices_rules_db_performance_prevent_lazy_loading_in_development, _agents_skills_laravel_best_practices_rules_advanced_queries_setrelation, _agents_skills_laravel_best_practices_rules_db_performance_withcount [INFERRED 0.85]
- **Typed frontend-to-backend wiring** — _agents_skills_wayfinder_development_skill_wayfinder_development, _agents_skills_inertia_vue_development_skill_inertia_vue_development, _agents_skills_inertia_vue_development_skill_form_component, _agents_skills_wayfinder_development_skill_actions_routes_imports [INFERRED 0.75]
- **After-Commit Dispatch in Transactions** — _claude_skills_laravel_best_practices_rules_events_notifications_shoulddispatchaftercommit, _claude_skills_laravel_best_practices_rules_events_notifications_notification_aftercommit, _claude_skills_laravel_best_practices_rules_mail_mailable_aftercommit [INFERRED 0.85]
- **N+1 Query Prevention** — _claude_skills_laravel_best_practices_rules_db_performance_eager_loading, _claude_skills_laravel_best_practices_rules_db_performance_prevent_lazy_loading, _claude_skills_laravel_best_practices_rules_advanced_queries_setrelation, _claude_skills_laravel_best_practices_rules_db_performance_withcount [INFERRED 0.85]
- **Memory-Efficient Large Dataset Iteration** — claude_skills_laravel_best_practices_rules_db_performance_chunk_large_datasets, _claude_skills_laravel_best_practices_rules_db_performance_cursor, _claude_skills_laravel_best_practices_rules_collections_cursor_vs_lazy, _claude_skills_laravel_best_practices_rules_collections_lazybyid [INFERRED 0.85]
- **Module activation -> permission seeding -> entitlement invalidation** — agents_tenant_plan_subscriber, agents_subscription_module_changed, docs_architecture_plans_modules_permissions_tenant_module_permission_syncer, docs_architecture_plans_modules_permissions_invalidate_tenant_entitlements_cache, docs_architecture_plans_modules_permissions_tenant_entitlements_service, docs_architecture_plans_modules_permissions_tenant_acl [INFERRED 0.85]
- **CI quality pipeline (lint, types, tests)** — _github_workflows_lint_linter_workflow, _github_workflows_tests_tests_workflow, _github_workflows_lint_composer_lint_pint, _github_workflows_tests_composer_types_check, _github_workflows_tests_php_artisan_test, _github_workflows_lint_npm_lint [INFERRED 0.85]
- **Tenant commercial state model** — docs_architecture_plans_modules_permissions_subscriptions, docs_architecture_plans_modules_permissions_subscription_changes, docs_architecture_plans_modules_permissions_subscription_modules, docs_architecture_plans_modules_permissions_tenant_entitlements [EXTRACTED 1.00]

## Communities (278 total, 39 thin omitted)

### Community 0 - "HTTP Controllers & Config"
Cohesion: 0.05
Nodes (35): Controller, Illuminate\Auth\Events\PasswordReset, Illuminate\Http\Request, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Password, Illuminate\Support\Str, Illuminate\Validation\ValidationException (+27 more)

### Community 1 - "Tenant & User Models"
Cohesion: 0.05
Nodes (31): Tenant, User, SupportTicketPolicy, UserPolicy, TenantPresenter, TenantUserInvitations, Illuminate\Auth\Access\Response, Illuminate\Auth\Notifications\VerifyEmail (+23 more)

### Community 2 - "Requester Ticket & Slot Picker"
Cohesion: 0.05
Nodes (50): { date, time }, props, RequesterTicket, emit, props, selectDate(), selected, selectType() (+42 more)

### Community 3 - "UI Badges, Pagination & KPIs"
Cohesion: 0.06
Nodes (45): BadgeTone, classes, props, toneClasses, PaginationLink, { t }, toneClasses, isInternal (+37 more)

### Community 4 - "Ticket Billing Enums"
Cohesion: 0.09
Nodes (19): TicketBillingMode, TicketBillingStatus, TicketCategory, TicketChannel, TicketPriority, AttachmentStore, OpenTicketData, CarbonImmutable (+11 more)

### Community 5 - "Support Ticket Model"
Cohesion: 0.06
Nodes (12): SupportTicket, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Http\RedirectResponse, Illuminate\Pagination\LengthAwarePaginator, PasswordController, VerifyEmailController, ReportController, TicketActionController (+4 more)

### Community 6 - "Attachments & Images"
Cohesion: 0.09
Nodes (15): Image, SubscriptionChange, SupportBusinessHour, SupportRating, SupportTechnicianShift, SupportTicketEvent, SupportTimeEntry, Carbon\CarbonImmutable (+7 more)

### Community 7 - "App Shell Branding"
Cohesion: 0.06
Nodes (34): appName, markSizes, wordSizes, { t }, brand, props, context, { date } (+26 more)

### Community 8 - "Inertia & Wayfinder Skills"
Cohesion: 0.05
Nodes (47): Inertia Vue Development Skill, Inertia <Form> Component, Layout Props (setLayoutProps), Link Prefetching, useForm Composable, useHttp Standalone HTTP Requests, @/actions Imports, Wayfinder Development Skill (+39 more)

### Community 9 - "Frontend Dev Dependencies"
Cohesion: 0.04
Nodes (48): eslint, eslint-config-prettier, eslint-import-resolver-typescript, @eslint/js, eslint-plugin-import, eslint-plugin-vue, @laravel/vite-plugin-wayfinder, lightningcss-linux-x64-gnu (+40 more)

### Community 10 - "SEO & Home Controllers"
Cohesion: 0.05
Nodes (24): HomeController, SeoController, Controller, Illuminate\Foundation\Support\Providers\RouteServiceProvider, Illuminate\Http\Response, Illuminate\Support\Facades\Route, RouteServiceProvider, Modules\Central\Http\Controllers\Auth\AuthenticatedSessionController (+16 more)

### Community 11 - "Page Chrome Components"
Cohesion: 0.08
Nodes (26): { t }, { t }, { t }, sections, props, props, props, props (+18 more)

### Community 12 - "Profile Photo Upload"
Cohesion: 0.06
Nodes (32): fileInput, form, isRemoving, props, { t }, initials, props, Replacements (+24 more)

### Community 13 - "Appearance & Flash Toasts"
Cohesion: 0.07
Nodes (32): { appearance, updateAppearance }, options, { t }, dismiss(), iconClasses, icons, page, show() (+24 more)

### Community 14 - "Ticket Status & Events"
Cohesion: 0.14
Nodes (7): TicketAuthorType, TicketEventType, TicketStatus, self, SupportActor, SupportTicketManager, Illuminate\Database\ConnectionInterface

### Community 15 - "Support Appointments"
Cohesion: 0.12
Nodes (7): AppointmentStatus, SupportAppointment, AppointmentBooked, SupportBookingManager, DomainException, AppointmentController, thirtyMinuteType()

### Community 16 - "Polymorphic Attachments"
Cohesion: 0.09
Nodes (15): Attachment, HasAttachments, HasTenantAttachments, Attachable, TenantAttachment, AttachmentPolicy, Illuminate\Database\ClassMorphViolationException, Illuminate\Database\Eloquent\Relations\MorphMany (+7 more)

### Community 17 - "Scheduled Subscription Changes"
Cohesion: 0.11
Nodes (11): ApplyScheduledSubscriptionChanges, CarbonImmutable, TenantPlanSubscriber, TenantProvisioner, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, Illuminate\Validation\Validator, SubscriptionChange (+3 more)

### Community 18 - "Support Schedule Admin"
Cohesion: 0.06
Nodes (29): activeTypes, AttendanceType, blackoutDatesError, blackoutForm, { dateTime, time, dayKey }, durationPresets, editing, editTechnician() (+21 more)

### Community 19 - "App Shell Navigation"
Cohesion: 0.07
Nodes (27): activeItem, activeSection, authUser, breadcrumbs, closeMenus(), collapseLabel, currentPath, handleKeydown() (+19 more)

### Community 20 - "Support Availability Settings"
Cohesion: 0.17
Nodes (7): SupportAttendanceType, SupportSetting, SupportTechnician, CarbonImmutable, SupportAvailability, Carbon\CarbonInterface, AppointmentController

### Community 21 - "TypeScript Config"
Cohesion: 0.07
Nodes (28): DOM, DOM.Iterable, ESNext, resources/js/**/*.d.ts, resources/js/**/*.ts, resources/js/**/*.tsx, resources/js/**/*.vue, vite/client (+20 more)

### Community 22 - "Plans/Modules/Permissions Doc"
Cohesion: 0.07
Nodes (27): 10. Flujo de siembra de permisos hacia el tenant, 1. Catálogo central, 2. Addons = módulos existentes marcados como vendibles sueltos, 3. Estado comercial del tenant (central), 4. ACL del tenant (base de datos del tenant), 5. ACL central (personal de la plataforma), 6. Autorización en runtime: doble gate, 7. Enums vs catálogo dinámico (+19 more)

### Community 23 - "Tenant Header & Permissions"
Cohesion: 0.10
Nodes (22): { can }, props, tabs, TenantHeaderData, usePermissions(), can(), BadgeTone, subscriptionStatusTone() (+14 more)

### Community 24 - "DB Performance Rules"
Cohesion: 0.09
Nodes (25): addSelect() Subqueries, Compound Indexes Matching orderBy, Conditional Aggregates, setRelation() to Prevent Circular N+1, whereIn + Subquery Over whereHas, Database Performance Rules, Use withCount() for Counting Relations, Advanced Query Patterns (+17 more)

### Community 25 - "Modules & Permissions Catalog"
Cohesion: 0.10
Nodes (6): Module, ModulePermission, ModulePermissionFactory, GeneralModuleSeeder, Illuminate\Database\Eloquent\Relations\HasMany, GeneralPermissions

### Community 26 - "Frontend Runtime Dependencies"
Cohesion: 0.07
Nodes (27): clsx, concurrently, date-fns, @inertiajs/vite, @inertiajs/vue3, dependencies, clsx, concurrently (+19 more)

### Community 27 - "Module Activation Events"
Cohesion: 0.16
Nodes (8): SubscriptionModuleChanged, SubscriptionModule, Feature, Illuminate\Contracts\Events\ShouldDispatchAfterCommit, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Events\Dispatchable, Illuminate\Queue\SerializesModels, Illuminate\Support\Carbon

### Community 28 - "Central Users & Auth"
Cohesion: 0.12
Nodes (13): CentralUser, CentralAclSeeder, Illuminate\Foundation\Auth\User, featureManager(), limitTypeManager(), moduleManager(), planManager(), roleManager() (+5 more)

### Community 29 - "Blade & Collections Rules"
Cohesion: 0.09
Nodes (25): Blade Components over @include, Blade Fragments, Blade Views Rules, View Composers, cursor() vs lazy(), Collections Rules, Higher-Order Collection Messages, lazyById (+17 more)

### Community 30 - "Agent Guidelines (AGENTS.md)"
Cohesion: 0.08
Nodes (24): APIs & Eloquent Resources, Application Structure & Architecture, Artisan, Conventions, Deployment, Do Things the Laravel Way, Documentation Files, Foundational Context (+16 more)

### Community 31 - "Subscription Enums"
Cohesion: 0.15
Nodes (7): ModuleSource, SubscriptionChangeStatus, SubscriptionChangeType, SubscriptionStatus, Plan, SubscriptionChangeFactory, PlanController

### Community 32 - "Central Form Requests"
Cohesion: 0.10
Nodes (7): Illuminate\Foundation\Http\FormRequest, ImpersonateTenantUserRequest, PasswordResetLinkRequest, ProfileUpdateRequest, PasswordResetLinkRequest, TwoFactorChallengeRequest, UpdateProfileRequest

### Community 33 - "Password & Registration Requests"
Cohesion: 0.08
Nodes (7): Illuminate\Validation\Rules\Password, NewPasswordRequest, RegisterCentralUserRequest, UpdatePasswordRequest, AcceptInvitationRequest, NewPasswordRequest, UpdatePasswordRequest

### Community 34 - "Identity & Activation Enums"
Cohesion: 0.09
Nodes (6): Gender, IdentityDocumentType, ModuleActivationAction, CarbonImmutable, SalesPeriod, Spatie\Enum\Laravel\Enum

### Community 35 - "Billing Period & UUID Keys"
Cohesion: 0.12
Nodes (9): BillingPeriod, UsesUuidPrimaryKey, Domain, ModulePrice, PlanPrice, ModulePriceFactory, PlanPriceFactory, Illuminate\Database\Eloquent\Concerns\HasUuids (+1 more)

### Community 36 - "SKILL"
Cohesion: 0.09
Nodes (22): 10. Routing & Controllers → `rules/routing.md`, 11. HTTP Client → `rules/http-client.md`, 12. Events, Notifications & Mail → `rules/events-notifications.md`, `rules/mail.md`, 13. Error Handling → `rules/error-handling.md`, 14. Task Scheduling → `rules/scheduling.md`, 15. Architecture → `rules/architecture.md`, 16. Migrations → `rules/migrations.md`, 17. Collections → `rules/collections.md` (+14 more)

### Community 37 - "RoleController"
Cohesion: 0.13
Nodes (6): Role, RegisteredUserController, RoleController, Modules\Central\Http\Requests\UpdateStaffRolesRequest, RoleController, Spatie\Permission\Models\Role

### Community 38 - "AppointmentCancelled"
Cohesion: 0.18
Nodes (8): AppointmentCancelled, RequesterReplied, TicketAssigned, TicketReceived, TenantUserInvited, Illuminate\Bus\Queueable, Illuminate\Contracts\Queue\ShouldQueue, Illuminate\Notifications\Notification

### Community 39 - "CLAUDE"
Cohesion: 0.10
Nodes (22): Dependabot Config, Dependabot github-actions weekly group (5-day cooldown), Run Pint (composer lint), Linter Workflow (quality job), Format Frontend (npm run format), Lint Frontend (npm run lint), Run Type Analysis (composer types:check), Build Assets (npm run build) (+14 more)

### Community 40 - "TenancyServiceProvider"
Cohesion: 0.13
Nodes (9): AppServiceProvider, TenancyServiceProvider, Illuminate\Contracts\Http\Kernel, Illuminate\Support\ServiceProvider, Stancl\JobPipeline\JobPipeline, Stancl\Tenancy\Events, Stancl\Tenancy\Jobs, Stancl\Tenancy\Listeners (+1 more)

### Community 41 - "DatabaseSeeder"
Cohesion: 0.15
Nodes (9): SupportLimits, DatabaseSeeder, SupportModuleSeeder, TenantDatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, CentralDatabaseSeeder, GeneralDatabaseSeeder (+1 more)

### Community 42 - "routing"
Cohesion: 0.10
Nodes (18): Implicit Route Model Binding, Resource Controllers, Routing & Controllers Rules, Scoped Bindings for Nested Resources, Rule::when() Conditional Validation, Validation & Forms Rules, Keep Controllers Thin, Routing & Controllers Best Practices (+10 more)

### Community 43 - "architecture"
Cohesion: 0.10
Nodes (19): Concurrency::run Parallel Execution, Context for Request-Scoped Data, defer() Post-Response Work, Dependency Injection, Architecture Rules, Architecture Best Practices, Code to Interfaces, Convention Over Configuration (+11 more)

### Community 44 - "events notifications"
Cohesion: 0.10
Nodes (20): Events Notifications Rules, Event Discovery, HasLocalePreference, afterCommit on Notifications, On-Demand Notifications, ShouldDispatchAfterCommit, assertQueued for Queued Mailables, Mail Rules (+12 more)

### Community 45 - "TenantEntitlements"
Cohesion: 0.16
Nodes (3): InvalidateTenantEntitlementsCache, SupportSla, TenantEntitlements

### Community 46 - "CacheTenancyBootstrapper"
Cohesion: 0.13
Nodes (15): CacheTenancyBootstrapper, CacheManager, Illuminate\Cache\CacheManager, Illuminate\Contracts\Foundation\Application, Spatie\Permission\PermissionRegistrar, Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper, Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper, Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper (+7 more)

### Community 47 - "events notifications"
Cohesion: 0.11
Nodes (19): Event Discovery, Events & Notifications Rules, afterCommit() on Notifications, On-Demand Notifications, ShouldDispatchAfterCommit, assertQueued() for Queued Mailables, Mail Rules, afterCommit() on Mailables (+11 more)

### Community 48 - "migrations"
Cohesion: 0.10
Nodes (19): addSelect Subqueries, Compound Indexes matching orderBy, Conditional Aggregates, Advanced Queries Rules, setRelation to prevent circular N+1, whereIn + Subquery over whereHas, Eager Loading Relationships, constrained() Foreign Keys (+11 more)

### Community 49 - "plans modules permissions"
Cohesion: 0.15
Nodes (20): Commercial Catalog (Plan, Module, Feature, LimitType), Dual Independent ACL (central vs web guard), SubscriptionModuleChanged event, CatalogSeeder, Central ACL (CentralUser, central guard), CentralAclSeeder, Central Catalog (plans, plan_prices, modules, features, limit_types, module_permissions), Runtime double gate (EnsureTenantHasModule + can:) (+12 more)

### Community 50 - "ScheduleController"
Cohesion: 0.15
Nodes (4): SupportBlackout, ScheduleController, SaveAttendanceTypeRequest, SaveTechnicianRequest

### Community 51 - "SKILL"
Cohesion: 0.10
Nodes (20): 10. Routing & Controllers → `rules/routing.md`, 11. HTTP Client → `rules/http-client.md`, 12. Events, Notifications & Mail → `rules/events-notifications.md`, `rules/mail.md`, 13. Error Handling → `rules/error-handling.md`, 14. Task Scheduling → `rules/scheduling.md`, 15. Architecture → `rules/architecture.md`, 16. Migrations → `rules/migrations.md`, 17. Collections → `rules/collections.md` (+12 more)

### Community 52 - "queue jobs"
Cohesion: 0.11
Nodes (19): Atomic Locks for Race Conditions, Http Client Rules, Explicit HTTP Timeouts, Http::fake in Tests, Request Pooling, Retry with Backoff, Queue Jobs Rules, Exponential Backoff (+11 more)

### Community 53 - "StoreLimitTypeRequest"
Cohesion: 0.11
Nodes (5): Illuminate\Validation\Rule, StoreLimitTypeRequest, UpdateRoleRequest, UpdateUserRolesRequest, BookTenantAppointmentRequest

### Community 54 - "architecture"
Cohesion: 0.12
Nodes (16): Architecture Rules, Context for Request-Scoped Data, defer() for Post-Response Work, Dependency Injection, Architecture Best Practices, Code to Interfaces, Convention Over Configuration, Default Sort by Descending (+8 more)

### Community 55 - "queue jobs"
Cohesion: 0.11
Nodes (16): Retry with Backoff, Exponential Backoff, Horizon for Complex Queues, Queue & Job Rules, retry_after Greater Than timeout, ShouldBeUnique, Always Implement `failed()`, Batch Related Jobs (+8 more)

### Community 56 - "routing"
Cohesion: 0.12
Nodes (16): Routing Rules, Resource Controllers, Implicit Route Model Binding, Scoped Bindings, Thin Controllers, after() Custom Validation, Validation Rules, Form Request Classes (+8 more)

### Community 57 - "SKILL"
Cohesion: 0.12
Nodes (17): Testing Rules, Event::fake After Factory Setup, Exceptions::fake, Factory States and Sequences, LazilyRefreshDatabase, Model Assertions, Architecture Testing (arch()), Pest Browser Testing (+9 more)

### Community 58 - "plans modules permissions"
Cohesion: 0.16
Nodes (18): TenantPlanSubscriber, Add-ons = modules with sellable_as_addon, ApplyScheduledSubscriptionChanges / subscriptions:apply-scheduled-changes, InvalidateTenantEntitlementsCache listener, SubscriptionChanges (upgrade now, downgrade at period end), subscription_limit_overrides (out of scope), SubscriptionModules (source plan|addon), Subscriptions (current tenant commercial state) (+10 more)

### Community 59 - "CentralPermissionSyncer"
Cohesion: 0.14
Nodes (6): Permission, CentralPermissionSyncer, CentralPermissions, SupportPermissions, Spatie\Permission\DefaultTeamResolver, Spatie\Permission\Models\Permission

### Community 60 - "composer"
Cohesion: 0.11
Nodes (18): scripts, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-update-cmd, pre-package-uninstall, types:check (+10 more)

### Community 61 - "ModuleFactory"
Cohesion: 0.14
Nodes (8): FeatureFactory, ModuleFactory, static, PlanFactory, SubscriptionModuleFactory, static, UserFactory, Illuminate\Database\Eloquent\Factories\Factory

### Community 62 - "blade views"
Cohesion: 0.12
Nodes (13): @aware for Nested Props, Blade Components Over @include, Blade & Views Rules, @pushOnce, View Composers, App::environment() Checks, Configuration Rules, Encrypted Env or External Secrets (+5 more)

### Community 63 - "SyncTenantPermissions"
Cohesion: 0.20
Nodes (8): CloseResolvedSupportTickets, ExpireLapsedSubscriptions, SyncCentralPermissions, Module, SyncTenantPermissions, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 64 - "Imageable"
Cohesion: 0.15
Nodes (4): HasImage, Imageable, Illuminate\Database\Eloquent\Relations\MorphOne, Illuminate\Validation\Rules\File

### Community 65 - "http client"
Cohesion: 0.12
Nodes (15): Explicit Timeouts, HTTP Client Rules, Request Pooling, Event::fake() After Factory Setup, recycle() in Factories, Factory States and Sequences, LazilyRefreshDatabase Over RefreshDatabase, Model Assertions (+7 more)

### Community 66 - "SKILL"
Cohesion: 0.16
Nodes (14): Browser Testing, Pest Testing 4 Skill, Architecture Testing, Assertions, Browser Test Example, Common Pitfalls, Datasets, Documentation (+6 more)

### Community 67 - "CLAUDE"
Cohesion: 0.18
Nodes (16): AGENTS.md Agent Guidelines, Graphify query/path/explain/update workflow, Listings via spatie/laravel-query-builder + useListingFilters/Pagination.vue, UUID Primary Keys (UsesUuidPrimaryKey; Tenant id exception), Whole-table stats prop for StatCards, CLAUDE.md Project Guidelines, Enforced Morph Map (Relation::enforceMorphMap), Idempotent Seeders (+8 more)

### Community 68 - "Subscription"
Cohesion: 0.17
Nodes (3): Subscription, SubscriptionFactory, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 69 - "CLAUDE"
Cohesion: 0.12
Nodes (15): Artisan, Deployment, Enums, Inertia, Inertia v3, Inertia + Vue, Laravel Boost, Laravel first (check the framework before building anything) (+7 more)

### Community 70 - "composer"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 71 - "composer"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 72 - "composer"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 73 - "SKILL"
Cohesion: 0.18
Nodes (15): Inertia Vue Development Skill, <Link> Component, setLayoutProps / Layout Props, useForm Composable, useHttp Hook, usePoll Polling, Deferred Props, HTTP Requests (+7 more)

### Community 74 - "StoreTenantRequest"
Cohesion: 0.18
Nodes (4): BillingPeriod, CatalogSeeder, StoreTenantRequest, supportTenant()

### Community 75 - "SKILL"
Cohesion: 0.14
Nodes (13): Basic Usage, Common Patterns, Common Pitfalls, CSS-First Configuration, Dark Mode, Documentation, Flexbox Layout, Grid Layout (+5 more)

### Community 76 - "EnsureTenantIsActive"
Cohesion: 0.22
Nodes (6): TenantAccessBlockReason, TenantStatus, EnsureTenantIsActive, Response, Illuminate\Support\Facades\Cache, Symfony\Component\HttpFoundation\Response

### Community 77 - "SetLocale"
Cohesion: 0.14
Nodes (10): SetLocale, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Support\Facades\App, Spatie\Permission\Middleware\PermissionMiddleware, Spatie\Permission\Middleware\RoleMiddleware (+2 more)

### Community 78 - "CentralUserFactory"
Cohesion: 0.18
Nodes (7): CentralUserFactory, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Relations\HasOne, Illuminate\Notifications\Notifiable, Laravel\Fortify\TwoFactorAuthenticatable, Spatie\Permission\Traits\HasRoles

### Community 79 - "UpdateProfilePhotoRequest"
Cohesion: 0.21
Nodes (4): ImageStore, ProfilePhotoController, UpdateProfilePhotoRequest, UpdateProfilePhotoRequest

### Community 80 - "SKILL"
Cohesion: 0.14
Nodes (13): Basic Usage, Common Patterns, Common Pitfalls, CSS-First Configuration, Dark Mode, Documentation, Flexbox Layout, Grid Layout (+5 more)

### Community 81 - "error handling"
Cohesion: 0.15
Nodes (11): Error Handling Rules, Context on Exception Classes, Force JSON Error Rendering for API, ShouldntReport, Add Context to Exception Classes, Enable `dontReportDuplicates()`, Error Handling Best Practices, Exception Reporting and Rendering (+3 more)

### Community 82 - "migrations"
Cohesion: 0.17
Nodes (12): constrained() for Foreign Keys, Migration Rules, Mirror Defaults in Model $attributes, Reversible down() Methods, Add Indexes in the Migration, Generate Migrations with Artisan, Keep Migrations Focused, Migration Best Practices (+4 more)

### Community 83 - "security"
Cohesion: 0.22
Nodes (12): Security Rules, Audit Dependencies, Authorize Every Action, CSRF Protection, Encrypt Sensitive Database Fields, Escape Output to Prevent XSS, Keep Secrets Out of Code, Mass Assignment Protection (+4 more)

### Community 84 - "security"
Cohesion: 0.22
Nodes (12): Security Rules, Encrypt Sensitive Fields, Audit Dependencies, CSRF Protection, Encrypt Sensitive Database Fields, Escape Output to Prevent XSS, Keep Secrets Out of Code, Mass Assignment Protection (+4 more)

### Community 85 - "LimitTypeController"
Cohesion: 0.23
Nodes (3): LimitType, LimitTypeFactory, LimitTypeController

### Community 86 - "AppointmentBooked"
Cohesion: 0.15
Nodes (7): MailMessage, MailMessage, MailMessage, MailMessage, MailMessage, MailMessage, Illuminate\Notifications\Messages\MailMessage

### Community 87 - "AppServiceProvider"
Cohesion: 0.17
Nodes (10): Illuminate\Auth\Events\Registered, Illuminate\Auth\Events\Verified, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Contracts\Auth\CanResetPassword, Illuminate\Database\Eloquent\Relations\Relation, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Event (+2 more)

### Community 88 - "composer"
Cohesion: 0.15
Nodes (12): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, Tests\\ (+4 more)

### Community 90 - "WeeklyHoursEditor"
Cohesion: 0.22
Nodes (8): addRange(), copyToOpenDays(), isOpen(), model, rangesOf(), templates, toggleDay(), weekdays

### Community 91 - "Index"
Cohesion: 0.17
Nodes (12): ticketPriorityTone(), activeView, applyFilters(), assignee, { dateTime }, Filters, priority, props (+4 more)

### Community 92 - "eloquent"
Cohesion: 0.18
Nodes (10): Eloquent Rules, Local Scopes for Reusable Queries, Apply Global Scopes Sparingly, Avoid Hardcoded Table Names in Queries, Cast Date Columns Properly, Define Attribute Casts, Eloquent Best Practices, Use Correct Relationship Types (+2 more)

### Community 93 - "error handling"
Cohesion: 0.17
Nodes (11): Error Handling Rules, dontReportDuplicates, Force JSON Error Rendering for API, ShouldntReport, Add Context to Exception Classes, Enable `dontReportDuplicates()`, Error Handling Best Practices, Exception Reporting and Rendering (+3 more)

### Community 94 - "AGENTS"
Cohesion: 0.17
Nodes (12): Enums, Graphify, Inertia + Vue, Laravel first (check the framework before building anything), Listings, filters and pagination, Model IDs, Modules/Central (nwidart), Project-Specific Conventions (+4 more)

### Community 95 - "SupportTicketPresenter"
Cohesion: 0.38
Nodes (3): PreventAccessFromTenantDomains, SupportTicketPresenter, Closure

### Community 96 - "FeatureController"
Cohesion: 0.24
Nodes (3): Feature, Illuminate\Database\QueryException, FeatureController

### Community 97 - "SupportCalendar"
Cohesion: 0.32
Nodes (3): CarbonImmutable, SupportCalendar, Illuminate\Support\Collection

### Community 98 - "SKILL"
Cohesion: 0.17
Nodes (11): Assertions, Basic Test Structure, Basic Usage, Common Pitfalls, Creating Tests, Datasets, Documentation, Mocking (+3 more)

### Community 99 - "composer"
Cohesion: 0.17
Nodes (12): require, inertiajs/inertia-laravel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder, nwidart/laravel-modules, php (+4 more)

### Community 100 - "composer"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/boost, laravel/pail, laravel/pao, laravel/pint, laravel/sail (+4 more)

### Community 101 - "ModuleController"
Cohesion: 0.27
Nodes (4): ModuleController, Module, Modules\Central\Http\Requests\StoreModuleRequest, Modules\Central\Http\Requests\UpdateModuleRequest

### Community 102 - "package"
Cohesion: 0.17
Nodes (12): devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, axios, postcss (+4 more)

### Community 103 - "global.d"
Cohesion: 0.20
Nodes (9): Auth, User, ComponentCustomProperties, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 104 - "SyncTenantModulePermissionsOnActivation"
Cohesion: 0.27
Nodes (3): SyncTenantModulePermissionsOnActivation, TenantModulePermissionSyncer, Throwable

### Community 105 - "LoginRequest"
Cohesion: 0.25
Nodes (4): Illuminate\Auth\EloquentUserProvider, Illuminate\Auth\Events\Lockout, Illuminate\Support\Facades\RateLimiter, LoginRequest

### Community 106 - "style"
Cohesion: 0.22
Nodes (9): Laravel Naming Conventions, Str & Arr Helpers, Conventions & Style Rules, Conventions & Style, Follow Laravel Naming Conventions, No Inline JS/CSS in Blade, No Unnecessary Comments, Prefer Shorter Readable Syntax (+1 more)

### Community 107 - "style"
Cohesion: 0.20
Nodes (9): Style Rules, Laravel Naming Conventions, Str & Arr Helpers, Conventions & Style, Follow Laravel Naming Conventions, No Inline JS/CSS in Blade, No Unnecessary Comments, Prefer Shorter Readable Syntax (+1 more)

### Community 108 - "SKILL"
Cohesion: 0.20
Nodes (9): Common Methods, Common Pitfalls, Documentation, Generate Routes, Import Patterns, Quick Reference, Verification, Wayfinder Development (+1 more)

### Community 109 - "StoreModuleRequest"
Cohesion: 0.24
Nodes (3): Action, StoreModuleRequest, UpdateModuleRequest

### Community 110 - "TenantLimitGuard"
Cohesion: 0.24
Nodes (3): TenantLimitExceeded, TenantLimitGuard, RuntimeException

### Community 111 - "package"
Cohesion: 0.20
Nodes (10): axios, devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, vite (+2 more)

### Community 112 - "advanced queries"
Cohesion: 0.20
Nodes (9): Advanced Query Patterns, Create Dynamic Relationships via Subquery FK, Prefer `whereIn` + Subquery Over `whereHas`, Sometimes Two Simple Queries Beat One Complex Query, Use `addSelect()` Subqueries for Single Values from Has-Many, Use Compound Indexes Matching `orderBy` Column Order, Use Conditional Aggregates Instead of Multiple Count Queries, Use Correlated Subqueries for Has-Many Ordering (+1 more)

### Community 113 - "queue jobs"
Cohesion: 0.20
Nodes (9): Always Implement `failed()`, Batch Related Jobs, Implement `ShouldBeUnique`, Queue & Job Best Practices, `retryUntil()` Needs `$tries = 0`, Set `retry_after` Greater Than `timeout`, Use Exponential Backoff, Use Horizon for Complex Queue Scenarios (+1 more)

### Community 115 - "EventServiceProvider"
Cohesion: 0.20
Nodes (4): Illuminate\Foundation\Support\Providers\EventServiceProvider, EventServiceProvider, EventServiceProvider, EventServiceProvider

### Community 116 - "SecurityController"
Cohesion: 0.29
Nodes (5): Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication, Laravel\Fortify\Actions\DisableTwoFactorAuthentication, Laravel\Fortify\Actions\EnableTwoFactorAuthentication, Laravel\Fortify\Actions\GenerateNewRecoveryCodes, SecurityController

### Community 117 - "package"
Cohesion: 0.20
Nodes (10): devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, axios, postcss (+2 more)

### Community 118 - "SKILL"
Cohesion: 0.22
Nodes (8): Basic Usage, Common Pitfalls, Documentation, Inertia Vue Development, Page Component Structure, Page Components Location, Server-Side Patterns, When to Apply

### Community 119 - "caching"
Cohesion: 0.22
Nodes (8): Caching Best Practices, Configure Failover Cache Stores in Production, Use `Cache::add()` for Atomic Conditional Writes, Use `Cache::flexible()` for Stale-While-Revalidate, Use `Cache::memo()` to Avoid Redundant Hits Within a Request, Use `Cache::remember()` Instead of Manual Get/Put, Use Cache Tags to Invalidate Related Groups, Use `once()` for Per-Request Memoization

### Community 120 - "HandleInertiaRequests"
Cohesion: 0.25
Nodes (3): HandleInertiaRequests, Inertia\Middleware, ImpersonationController

### Community 121 - "TicketReplied"
Cohesion: 0.28
Nodes (3): SupportTicketMessage, MailMessage, TicketReplied

### Community 122 - "caching"
Cohesion: 0.22
Nodes (8): Caching Best Practices, Configure Failover Cache Stores in Production, Use `Cache::add()` for Atomic Conditional Writes, Use `Cache::flexible()` for Stale-While-Revalidate, Use `Cache::memo()` to Avoid Redundant Hits Within a Request, Use `Cache::remember()` Instead of Manual Get/Put, Use Cache Tags to Invalidate Related Groups, Use `once()` for Per-Request Memoization

### Community 123 - "eloquent"
Cohesion: 0.22
Nodes (8): Apply Global Scopes Sparingly, Avoid Hardcoded Table Names in Queries, Cast Date Columns Properly, Define Attribute Casts, Eloquent Best Practices, Use Correct Relationship Types, Use Local Scopes for Reusable Queries, Use `whereBelongsTo()` for Relationship Queries

### Community 124 - "2019 09 15 000010 create tenants table"
Cohesion: 0.28
Nodes (3): CreateTenantsTable, CreateDomainsTable, Illuminate\Database\Migrations\Migration

### Community 125 - "TimeField"
Cohesion: 0.25
Nodes (7): attrs, isMounted, groupedSlots, model, pad(), time, blackoutRange()

### Community 126 - "useAppearance"
Cohesion: 0.50
Nodes (8): getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), setCookie(), updateTheme(), useAppearance(), updateAppearance()

### Community 127 - "caching"
Cohesion: 0.29
Nodes (7): Atomic Locks for Race Conditions, Cache::add() Atomic Writes, Cache::flexible() Stale-While-Revalidate, Cache::memo(), Cache Tags, Caching Rules, once() Per-Request Memoization

### Community 128 - "blade views"
Cohesion: 0.25
Nodes (7): Blade & Views Best Practices, Prefer Blade Components Over `@include`, Use `$attributes->merge()` in Component Templates, Use `@aware` for Deeply Nested Component Props, Use Blade Fragments for Partial Re-Renders (htmx/Turbo), Use `@pushOnce` for Per-Component Scripts, Use View Composers for Shared View Data

### Community 129 - "scheduling"
Cohesion: 0.25
Nodes (7): Task Scheduling Best Practices, Use `environments()` to Restrict Tasks, Use `onOneServer()` on Multi-Server Deployments, Use `runInBackground()` for Concurrent Long Tasks, Use Schedule Groups for Shared Configuration, Use `takeUntilTimeout()` for Time-Bounded Processing, Use `withoutOverlapping()` on Variable-Duration Tasks

### Community 130 - "testing"
Cohesion: 0.25
Nodes (7): Call `Event::fake()` After Factory Setup, Testing Best Practices, Use `Exceptions::fake()` to Assert Exception Reporting, Use Factory States and Sequences, Use `LazilyRefreshDatabase` Over `RefreshDatabase`, Use Model Assertions Over Raw Database Assertions, Use `recycle()` to Share Relationship Instances Across Factories

### Community 132 - "blade views"
Cohesion: 0.25
Nodes (7): Blade & Views Best Practices, Prefer Blade Components Over `@include`, Use `$attributes->merge()` in Component Templates, Use `@aware` for Deeply Nested Component Props, Use Blade Fragments for Partial Re-Renders (htmx/Turbo), Use `@pushOnce` for Per-Component Scripts, Use View Composers for Shared View Data

### Community 133 - "db performance"
Cohesion: 0.25
Nodes (7): Add Database Indexes, Always Eager Load Relationships, Database Performance Best Practices, Prevent Lazy Loading in Development, Select Only Needed Columns, Use `cursor()` for Memory-Efficient Iteration, Use `withCount()` for Counting Relations

### Community 134 - "scheduling"
Cohesion: 0.25
Nodes (7): Task Scheduling Best Practices, Use `environments()` to Restrict Tasks, Use `onOneServer()` on Multi-Server Deployments, Use `runInBackground()` for Concurrent Long Tasks, Use Schedule Groups for Shared Configuration, Use `takeUntilTimeout()` for Time-Bounded Processing, Use `withoutOverlapping()` on Variable-Duration Tasks

### Community 135 - "testing"
Cohesion: 0.25
Nodes (7): Call `Event::fake()` After Factory Setup, Testing Best Practices, Use `Exceptions::fake()` to Assert Exception Reporting, Use Factory States and Sequences, Use `LazilyRefreshDatabase` Over `RefreshDatabase`, Use Model Assertions Over Raw Database Assertions, Use `recycle()` to Share Relationship Instances Across Factories

### Community 136 - "composer"
Cohesion: 0.25
Nodes (8): pestphp/pest-plugin, php-http/discovery, wikimedia/composer-merge-plugin, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 137 - "composer"
Cohesion: 0.25
Nodes (8): ci:check, dev, Composer\\Config::disableProcessTimeout, npm run format:check, npm run lint:check, npm run types:check, npx concurrently -c \"#93c5fd,#c4b5fd,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1\" \"npm run dev\" --names='server,queue,vite, @test

### Community 138 - "composer"
Cohesion: 0.25
Nodes (8): post-root-package-install, setup, composer install, npm install, npm run build, @php artisan key:generate, @php artisan migrate --force, @php -r \"file_exists('.env') || copy('.env.example', '.env');\

### Community 139 - "CentralServiceProvider"
Cohesion: 0.39
Nodes (5): Illuminate\Console\Scheduling\Schedule, CentralServiceProvider, GeneralServiceProvider, SupportServiceProvider, Nwidart\Modules\Support\ModuleServiceProvider

### Community 140 - "collections"
Cohesion: 0.29
Nodes (7): #[CollectedBy] Custom Collections, Collection Rules, cursor() vs lazy(), Higher-Order Messages, lazyById() When Updating, toQuery() for Bulk Operations, Use cursor() for Memory-Efficient Iteration

### Community 141 - "caching"
Cohesion: 0.33
Nodes (7): Cache::flexible Stale-While-Revalidate, Cache::memo, Cache::remember, Cache Tags, Caching Rules, Failover Cache Stores, once() Per-Request Memoization

### Community 142 - "collections"
Cohesion: 0.29
Nodes (6): Choose `cursor()` vs. `lazy()` Correctly, Collection Best Practices, Use `#[CollectedBy]` for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use `lazyById()` When Updating Records While Iterating, Use `toQuery()` for Bulk Operations on Collections

### Community 143 - "mail"
Cohesion: 0.29
Nodes (6): Implement `ShouldQueue` on the Mailable Class, Mail Best Practices, Separate Content Tests from Sending Tests, Use `afterCommit()` on Mailables Inside Transactions, Use `assertQueued()` Not `assertSent()` for Queued Mailables, Use Markdown Mailables for Transactional Emails

### Community 144 - "collections"
Cohesion: 0.29
Nodes (6): Choose `cursor()` vs. `lazy()` Correctly, Collection Best Practices, Use `#[CollectedBy]` for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use `lazyById()` When Updating Records While Iterating, Use `toQuery()` for Bulk Operations on Collections

### Community 145 - "http client"
Cohesion: 0.29
Nodes (6): Always Set Explicit Timeouts, Fake HTTP Calls in Tests, Handle Errors Explicitly, HTTP Client Best Practices, Use Request Pooling for Concurrent Requests, Use Retry with Backoff for External APIs

### Community 146 - "mail"
Cohesion: 0.29
Nodes (6): Implement `ShouldQueue` on the Mailable Class, Mail Best Practices, Separate Content Tests from Sending Tests, Use `afterCommit()` on Mailables Inside Transactions, Use `assertQueued()` Not `assertSent()` for Queued Mailables, Use Markdown Mailables for Transactional Emails

### Community 147 - "validation"
Cohesion: 0.29
Nodes (6): Always Use `validated()`, Array vs. String Notation for Rules, Use Form Request Classes, Use `Rule::when()` for Conditional Validation, Use the `after()` Method for Custom Validation, Validation & Forms Best Practices

### Community 148 - "useSidebar"
Cohesion: 0.33
Nodes (5): isCollapsed, isRestored, readStoredValue(), useSidebar(), restore()

### Community 149 - "SKILL"
Cohesion: 0.33
Nodes (6): <Form> Component, @/actions and @/routes Imports, Wayfinder Development Skill, php artisan wayfinder:generate, Wayfinder + Inertia <Form>, wayfinder() Vite Plugin

### Community 150 - "SKILL"
Cohesion: 0.33
Nodes (6): search-docs tool, CSS-First Configuration (@theme), Dark Mode Variants, Gap-based Spacing, Replaced v4 Utilities, Tailwind CSS Development Skill

### Community 151 - "SKILL"
Cohesion: 0.33
Nodes (6): CSS-First Configuration (@theme), Dark Mode Variants, Tailwind CSS Development Skill, Gap-Based Spacing, @import "tailwindcss", Replaced v3 Utilities

### Community 152 - "config"
Cohesion: 0.33
Nodes (5): Configuration Best Practices, `env()` Only in Config Files, Use `App::environment()` for Environment Checks, Use Constants and Language Files, Use Encrypted Env or External Secrets

### Community 154 - "CLAUDE"
Cohesion: 0.33
Nodes (6): APIs & Eloquent Resources, Do Things the Laravel Way, Model Creation, Testing, URL Generation, Vite Error

### Community 155 - "config"
Cohesion: 0.33
Nodes (5): Configuration Best Practices, `env()` Only in Config Files, Use `App::environment()` for Environment Checks, Use Constants and Language Files, Use Encrypted Env or External Secrets

### Community 156 - "composer"
Cohesion: 0.33
Nodes (6): extra, laravel, merge-plugin, dont-discover, include, Modules/*/composer.json

### Community 159 - "package"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 160 - "package"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 161 - "package"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 162 - "favicon"
Cohesion: 0.40
Nodes (6): favicon.svg (App Favicon), Amber Accent Dot (#F5A524), Brand Palette (navy #121A42, white, blue #5B9BF2, amber #F5A524), White Open Hexagon Outline, App Brand Mark (hexagon N with accent dot), Blue N Glyph (#5B9BF2)

### Community 163 - "SKILL"
Cohesion: 0.40
Nodes (5): Basic Link Component, Client-Side Navigation, Link with Method, Prefetching, Programmatic Navigation

### Community 164 - "SKILL"
Cohesion: 0.40
Nodes (5): Form Component (Recommended), Form Component Reset Props, Form Component With All Props, Form Handling, `useForm` Composable

### Community 165 - "SKILL"
Cohesion: 0.40
Nodes (5): Basic Test Structure, Basic Usage, Creating Tests, Running Tests, Test Organization

### Community 168 - "PlanLimitPivot"
Cohesion: 0.60
Nodes (3): PlanLimitPivot, SubscriptionLimitPivot, Illuminate\Database\Eloquent\Relations\Pivot

### Community 169 - "composer"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 170 - "composer"
Cohesion: 0.40
Nodes (5): test, @lint:check, @php artisan config:clear --ansi, @php artisan test, @types:check

### Community 171 - "logging"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 172 - "query 20260905 234652 determinar debilid"
Cohesion: 0.40
Nodes (4): Answer, Outcome, Q: Determinar debilidades para gestionar tenants empresariales y comercializar productos de software como firma electronica, ISO, privacidad y ensenanza, Source Nodes

### Community 176 - "Index"
Cohesion: 0.40
Nodes (5): createTechnician(), hoursChanged, saveTechnician(), toHoursModel(), toShifts()

### Community 180 - "2026 09 26 214346 use morph aliases for "
Cohesion: 0.83
Nodes (3): down(), rename(), up()

### Community 181 - "2026 09 26 214346 use morph aliases for "
Cohesion: 0.83
Nodes (3): down(), rename(), up()

### Community 182 - "console"
Cohesion: 0.50
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 197 - "Index"
Cohesion: 0.50
Nodes (4): format(), goToWeek(), onWeekPicked(), submitBlackout()

### Community 198 - "Index"
Cohesion: 0.50
Nodes (4): addDays(), days, formatDay(), weekTitle

## Knowledge Gaps
- **902 isolated node(s):** `BadgeTone`, `controlStatements`, `paddingAroundControl`, `Basic Usage`, `Common Pitfalls` (+897 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1528 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **39 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `CentralUser` connect `Central Users & Auth` to `HTTP Controllers & Config`, `Tenant & User Models`, `Ticket Billing Enums`, `Support Ticket Model`, `Attachments & Images`, `Ticket Status & Events`, `Support Appointments`, `Polymorphic Attachments`, `Scheduled Subscription Changes`, `Support Availability Settings`, `Modules & Permissions Catalog`, `Module Activation Events`, `Billing Period & UUID Keys`, `RoleController`, `ScheduleController`, `2026 09 26 214346 use morph aliases for `, `StoreLimitTypeRequest`, `CentralPermissionSyncer`, `Imageable`, `CentralUserFactory`, `UpdateProfilePhotoRequest`, `AppServiceProvider`, `HandleInertiaRequests`?**
  _High betweenness centrality (0.023) - this node is a cross-community bridge._
- **Why does `User` connect `Tenant & User Models` to `Imageable`, `HTTP Controllers & Config`, `Billing Period & UUID Keys`, `Ticket Billing Enums`, `Support Ticket Model`, `Attachments & Images`, `RoleController`, `LoginRequest`, `CentralUserFactory`, `Polymorphic Attachments`, `Scheduled Subscription Changes`, `SecurityController`, `2026 09 26 214346 use morph aliases for `, `AppServiceProvider`, `Module Activation Events`, `Central Users & Auth`?**
  _High betweenness centrality (0.020) - this node is a cross-community bridge._
- **Why does `Tenant` connect `Tenant & User Models` to `HTTP Controllers & Config`, `Ticket Billing Enums`, `Support Ticket Model`, `Ticket Status & Events`, `Support Appointments`, `Polymorphic Attachments`, `Scheduled Subscription Changes`, `Module Activation Events`, `Subscription Enums`, `Billing Period & UUID Keys`, `RoleController`, `TenantEntitlements`, `CacheTenancyBootstrapper`, `EnsureTenantHasFeature`, `EnsureTenantHasModule`, `SyncTenantPermissions`, `StoreTenantRequest`, `EnsureTenantIsActive`, `CentralUserFactory`, `TenantAssetsTest`, `SyncTenantModulePermissionsOnActivation`, `TenantLimitGuard`, `HandleInertiaRequests`?**
  _High betweenness centrality (0.019) - this node is a cross-community bridge._
- **What connects `BadgeTone`, `controlStatements`, `paddingAroundControl` to the rest of the system?**
  _902 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `HTTP Controllers & Config` be split into smaller, more focused modules?**
  _Cohesion score 0.05087572977481234 - nodes in this community are weakly interconnected._
- **Should `Tenant & User Models` be split into smaller, more focused modules?**
  _Cohesion score 0.05087719298245614 - nodes in this community are weakly interconnected._
- **Should `Requester Ticket & Slot Picker` be split into smaller, more focused modules?**
  _Cohesion score 0.051360842844600525 - nodes in this community are weakly interconnected._
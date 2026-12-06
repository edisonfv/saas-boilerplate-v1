# Graph Report - summary-cards-optimization-22c20f  (2026-12-06)

## Corpus Check
- 12 files · ~138,142 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 3387 nodes · 6944 edges · 271 communities (162 shown, 42 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 112 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Requester Ticket & Slot Picker
- UI Badges, Pagination & KPIs
- Ticket Billing Enums
- AppointmentCancelled
- Tenant & User Models
- App Shell Branding
- HTTP Controllers & Config
- Tenant & User Models (2)
- Frontend Dev Dependencies
- Inertia & Wayfinder Skills
- Scheduled Subscription Changes
- Page Chrome Components
- HTTP Controllers & Config (2)
- Profile Photo Upload
- HTTP Controllers & Config (3)
- Central Users & Auth
- RoleController
- Identity & Activation Enums
- Polymorphic Attachments
- Support Appointments
- Appearance & Flash Toasts
- Subscription Enums
- Ticket Status & Events
- Billing Period & UUID Keys
- Support Schedule Admin
- App Shell Navigation
- plans modules permissions
- Attachments & Images
- Imageable
- ScheduleController
- Blade & Collections Rules
- TypeScript Config
- Plans/Modules/Permissions Doc
- Tenant Header & Permissions
- Attachments & Images (2)
- Frontend Runtime Dependencies
- Module Activation Events
- Modules & Permissions Catalog
- routing
- Support Availability Settings
- SKILL
- DatabaseSeeder
- CLAUDE
- StoreTenantRequest
- CacheTenancyBootstrapper
- CLAUDE (2)
- architecture
- events notifications
- events notifications (2)
- routing (2)
- migrations
- SKILL (2)
- DB Performance Rules
- queue jobs
- architecture (2)
- SKILL (3)
- composer
- queue jobs (2)
- Agent Guidelines (AGENTS.md)
- StoreModuleRequest
- EnsureTenantHasFeature
- FeatureController
- SupportCalendar
- Central Form Requests
- Password & Registration Requests
- http client
- SKILL (4)
- CLAUDE (3)
- 0001 01 01 000000 create sessions table
- composer (2)
- composer (3)
- composer (4)
- SKILL (5)
- TenancyServiceProvider
- SEO & Home Controllers
- SKILL (6)
- SupportLinks
- SKILL (7)
- Support Ticket Model
- DB Performance Rules (2)
- blade views
- error handling
- security
- security (2)
- SKILL (8)
- SyncTenantPermissions
- SupportTicketPresenter
- Polymorphic Attachments (2)
- composer (5)
- 2026 07 04 195817 create module permissi
- ModuleController
- Support Ticket Model (2)
- WeeklyHoursEditor
- Index
- eloquent
- migrations (2)
- error handling (2)
- AGENTS
- SEO & Home Controllers (2)
- Polymorphic Attachments (3)
- SKILL (9)
- composer (6)
- composer (7)
- 2019 09 15 000010 create tenants table
- package
- global.d
- SEO & Home Controllers (3)
- Subscription Enums (2)
- style
- style (2)
- SKILL (10)
- SEO & Home Controllers (4)
- package (2)
- SetLocale
- advanced queries
- queue jobs (3)
- EventServiceProvider
- package (3)
- config
- config (2)
- caching
- caching (2)
- eloquent (2)
- TimeField
- useAppearance
- caching (3)
- Agent Guidelines (AGENTS.md) (2)
- blade views (2)
- scheduling
- testing
- blade views (3)
- scheduling (2)
- testing (2)
- composer (8)
- composer (9)
- composer (10)
- CentralServiceProvider
- HTTP Controllers & Config (4)
- caching (4)
- collections
- mail
- EnsureTenantIsActive
- TenancyServiceProvider (2)
- collections (2)
- http client (2)
- mail (2)
- useSidebar
- SKILL (11)
- SKILL (12)
- SKILL (13)
- plans modules permissions (2)
- composer (11)
- CentralLoginRequest
- package (4)
- LoginRequest
- package (5)
- package (6)
- favicon
- SKILL (14)
- SKILL (15)
- PlanLimitPivot
- Support Ticket Model (3)
- composer (12)
- composer (13)
- logging
- query 20260905 234652 determinar debilid
- SEO & Home Controllers (5)
- Index (2)
- ModuleFactory
- 2026 09 26 214346 use morph aliases for 
- 2026 09 26 214346 use morph aliases for  (2)
- console
- Central Form Requests (2)
- Central Form Requests (3)
- Password & Registration Requests (2)
- StoreLimitTypeRequest
- StoreRoleRequest
- BookAppointmentRequest
- StoreBlackoutRequest
- UpdateFeatureRequest
- UpdateLimitTypeRequest
- UpdatePlanRequest
- UpdateRoleRequest
- UpdateStaffRolesRequest
- Password & Registration Requests (3)
- Central Form Requests (4)
- StoreRoleRequest (2)
- StoreUserRequest
- Central Form Requests (5)
- StoreLimitTypeRequest (2)
- StoreLimitTypeRequest (3)
- StoreLimitTypeRequest (4)
- Index (3)
- Index (4)
- modules
- eslint.config
- .mcp
- apple touch icon
- artisan
- fortify
- pnpm workspace
- support
- vue shims.d
- static

## God Nodes (most connected - your core abstractions)
1. `Tenant` - 121 edges
2. `SupportTicket` - 121 edges
3. `CentralUser` - 77 edges
4. `User` - 71 edges
5. `SupportActor` - 55 edges
6. `SupportTicketManager` - 49 edges
7. `Role` - 48 edges
8. `TenantEntitlements` - 46 edges
9. `SupportAppointment` - 42 edges
10. `Controller` - 31 edges

## Surprising Connections (you probably didn't know these)
- `Commercial Catalog (Plan, Module, Feature, LimitType)` --semantically_similar_to--> `Central Catalog (plans, plan_prices, modules, features, limit_types, module_permissions)`  [INFERRED] [semantically similar]
  AGENTS.md → docs/architecture/plans-modules-permissions.md
- `Dual Independent ACL (central vs web guard)` --semantically_similar_to--> `Central ACL (CentralUser, central guard)`  [INFERRED] [semantically similar]
  AGENTS.md → docs/architecture/plans-modules-permissions.md
- `Dual Independent ACL (central vs web guard)` --semantically_similar_to--> `Tenant ACL (Spatie in tenant DB, web guard)`  [INFERRED] [semantically similar]
  AGENTS.md → docs/architecture/plans-modules-permissions.md
- `AGENTS.md Agent Guidelines` --semantically_similar_to--> `CLAUDE.md Project Guidelines`  [INFERRED] [semantically similar]
  AGENTS.md → CLAUDE.md
- `authFlowTenant()` --calls--> `Tenant`  [EXTRACTED]
  tests/Feature/Tenant/TenantAuthFlowsTest.php → app/Models/Tenant.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Tenant commercial state model** — docs_architecture_plans_modules_permissions_subscriptions, docs_architecture_plans_modules_permissions_subscription_changes, docs_architecture_plans_modules_permissions_subscription_modules, docs_architecture_plans_modules_permissions_tenant_entitlements [EXTRACTED 1.00]
- **Typed frontend-to-backend wiring** — _agents_skills_wayfinder_development_skill_wayfinder_development, _agents_skills_inertia_vue_development_skill_inertia_vue_development, _agents_skills_inertia_vue_development_skill_form_component, _agents_skills_wayfinder_development_skill_actions_routes_imports [INFERRED 0.75]
- **Dispatch side effects after DB transaction commits** — _agents_skills_laravel_best_practices_rules_events_notifications_shoulddispatchaftercommit, _agents_skills_laravel_best_practices_rules_events_notifications_notification_aftercommit, _agents_skills_laravel_best_practices_rules_mail_mailable_aftercommit [INFERRED 0.85]
- **CI quality pipeline (lint, types, tests)** — _github_workflows_lint_linter_workflow, _github_workflows_tests_tests_workflow, _github_workflows_lint_composer_lint_pint, _github_workflows_tests_composer_types_check, _github_workflows_tests_php_artisan_test, _github_workflows_lint_npm_lint [INFERRED 0.85]
- **Memory-Efficient Large Dataset Iteration** — claude_skills_laravel_best_practices_rules_db_performance_chunk_large_datasets, _claude_skills_laravel_best_practices_rules_db_performance_cursor, _claude_skills_laravel_best_practices_rules_collections_cursor_vs_lazy, _claude_skills_laravel_best_practices_rules_collections_lazybyid [INFERRED 0.85]
- **N+1 Query Prevention** — _claude_skills_laravel_best_practices_rules_db_performance_eager_loading, _claude_skills_laravel_best_practices_rules_db_performance_prevent_lazy_loading, _claude_skills_laravel_best_practices_rules_advanced_queries_setrelation, _claude_skills_laravel_best_practices_rules_db_performance_withcount [INFERRED 0.85]
- **N+1 query prevention** — agents_skills_laravel_best_practices_rules_db_performance_always_eager_load_relationships, agents_skills_laravel_best_practices_rules_db_performance_prevent_lazy_loading_in_development, _agents_skills_laravel_best_practices_rules_advanced_queries_setrelation, _agents_skills_laravel_best_practices_rules_db_performance_withcount [INFERRED 0.85]
- **Module activation -> permission seeding -> entitlement invalidation** — agents_tenant_plan_subscriber, agents_subscription_module_changed, docs_architecture_plans_modules_permissions_tenant_module_permission_syncer, docs_architecture_plans_modules_permissions_invalidate_tenant_entitlements_cache, docs_architecture_plans_modules_permissions_tenant_entitlements_service, docs_architecture_plans_modules_permissions_tenant_acl [INFERRED 0.85]
- **After-Commit Dispatch in Transactions** — _claude_skills_laravel_best_practices_rules_events_notifications_shoulddispatchaftercommit, _claude_skills_laravel_best_practices_rules_events_notifications_notification_aftercommit, _claude_skills_laravel_best_practices_rules_mail_mailable_aftercommit [INFERRED 0.85]

## Communities (271 total, 42 thin omitted)

### Community 0 - "Requester Ticket & Slot Picker"
Cohesion: 0.05
Nodes (50): { date, time }, props, RequesterTicket, emit, props, selectDate(), selected, selectType() (+42 more)

### Community 1 - "UI Badges, Pagination & KPIs"
Cohesion: 0.06
Nodes (45): BadgeTone, classes, props, toneClasses, PaginationLink, { t }, toneClasses, isInternal (+37 more)

### Community 2 - "Ticket Billing Enums"
Cohesion: 0.08
Nodes (20): TicketCategory, TicketChannel, TicketPriority, Attachment, AttachmentStore, OpenTicketData, SupportTicketFactory, Illuminate\Database\ClassMorphViolationException (+12 more)

### Community 3 - "AppointmentCancelled"
Cohesion: 0.07
Nodes (22): SupportTicket, MailMessage, AppointmentCancelled, MailMessage, MailMessage, RequesterReplied, MailMessage, TicketAssigned (+14 more)

### Community 4 - "Tenant & User Models"
Cohesion: 0.07
Nodes (20): Imageable, User, SupportTicketPolicy, UserPolicy, TenantUserInvitations, Illuminate\Auth\Access\Response, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Contracts\Auth\MustVerifyEmail (+12 more)

### Community 5 - "App Shell Branding"
Cohesion: 0.06
Nodes (34): appName, markSizes, wordSizes, { t }, brand, props, context, { date } (+26 more)

### Community 6 - "HTTP Controllers & Config"
Cohesion: 0.09
Nodes (20): Illuminate\Auth\EloquentUserProvider, Illuminate\Auth\Events\Lockout, Illuminate\Auth\Events\PasswordReset, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Log, Illuminate\Support\Facades\Password, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Str (+12 more)

### Community 7 - "Tenant & User Models (2)"
Cohesion: 0.08
Nodes (14): Module, SyncTenantPermissions, TenantStatus, InvalidateTenantEntitlementsCache, Tenant, TenantEntitlements, TenantLimitGuard, TenantPresenter (+6 more)

### Community 8 - "Frontend Dev Dependencies"
Cohesion: 0.04
Nodes (48): eslint, eslint-config-prettier, eslint-import-resolver-typescript, @eslint/js, eslint-plugin-import, eslint-plugin-vue, @laravel/vite-plugin-wayfinder, lightningcss-linux-x64-gnu (+40 more)

### Community 9 - "Inertia & Wayfinder Skills"
Cohesion: 0.05
Nodes (46): Inertia Vue Development Skill, Inertia <Form> Component, Layout Props (setLayoutProps), Link Prefetching, useForm Composable, useHttp Standalone HTTP Requests, @/actions Imports, Wayfinder Development Skill (+38 more)

### Community 10 - "Scheduled Subscription Changes"
Cohesion: 0.11
Nodes (11): Subscription, SubscriptionModule, CarbonImmutable, TenantPlanSubscriber, TenantProvisioner, SubscriptionFactory, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Support\Carbon (+3 more)

### Community 11 - "Page Chrome Components"
Cohesion: 0.08
Nodes (26): { t }, { t }, { t }, sections, props, props, props, props (+18 more)

### Community 12 - "HTTP Controllers & Config (2)"
Cohesion: 0.07
Nodes (16): HandleInertiaRequests, Illuminate\Http\Request, Inertia\Middleware, Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication, Laravel\Fortify\Actions\DisableTwoFactorAuthentication, Laravel\Fortify\Actions\EnableTwoFactorAuthentication, Laravel\Fortify\Actions\GenerateNewRecoveryCodes, ProfileController (+8 more)

### Community 13 - "Profile Photo Upload"
Cohesion: 0.06
Nodes (32): fileInput, form, isRemoving, props, { t }, initials, props, Replacements (+24 more)

### Community 14 - "HTTP Controllers & Config (3)"
Cohesion: 0.08
Nodes (15): Controller, LimitType, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Http\RedirectResponse, AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController (+7 more)

### Community 15 - "Central Users & Auth"
Cohesion: 0.06
Nodes (22): CentralUser, Illuminate\Auth\Events\Registered, Illuminate\Auth\Events\Verified, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Contracts\Auth\CanResetPassword, Illuminate\Foundation\Auth\User, Illuminate\Support\Facades\Date (+14 more)

### Community 16 - "RoleController"
Cohesion: 0.10
Nodes (13): Permission, Role, CentralPermissionSyncer, CentralAclSeeder, Illuminate\Support\Facades\DB, RoleController, RoleController, Modules\General\Http\Requests\UpdateUserRolesRequest (+5 more)

### Community 17 - "Identity & Activation Enums"
Cohesion: 0.07
Nodes (13): Gender, IdentityDocumentType, SalesPeriod, TicketBillingMode, TicketBillingStatus, CarbonImmutable, SupportUsage, Illuminate\Pagination\LengthAwarePaginator (+5 more)

### Community 18 - "Polymorphic Attachments"
Cohesion: 0.09
Nodes (20): TenantLimitExceeded, TenantStorage, Illuminate\Database\Eloquent\Attributes\Table, Illuminate\Database\Eloquent\Attributes\UsePolicy, Illuminate\Database\Eloquent\Relations\HasOne, Illuminate\Database\Eloquent\Relations\Relation, Illuminate\Http\UploadedFile, Illuminate\Support\Facades\Storage (+12 more)

### Community 19 - "Support Appointments"
Cohesion: 0.12
Nodes (8): AppointmentStatus, SupportAppointment, AppointmentBooked, SupportBookingManager, DomainException, Illuminate\Support\Facades\Notification, AppointmentController, AppointmentController

### Community 20 - "Appearance & Flash Toasts"
Cohesion: 0.07
Nodes (32): { appearance, updateAppearance }, options, { t }, dismiss(), iconClasses, icons, page, show() (+24 more)

### Community 21 - "Subscription Enums"
Cohesion: 0.08
Nodes (12): ModuleSource, SubscriptionChangeStatus, SubscriptionChangeType, SubscriptionStatus, Plan, SubscriptionChangeFactory, SubscriptionModuleFactory, CatalogSeeder (+4 more)

### Community 22 - "Ticket Status & Events"
Cohesion: 0.16
Nodes (6): TicketAuthorType, TicketEventType, TicketStatus, self, SupportActor, SupportTicketManager

### Community 23 - "Billing Period & UUID Keys"
Cohesion: 0.08
Nodes (15): BillingPeriod, UsesUuidPrimaryKey, Domain, ModulePrice, PlanPrice, CentralUserFactory, FeatureFactory, LimitTypeFactory (+7 more)

### Community 24 - "Support Schedule Admin"
Cohesion: 0.06
Nodes (29): activeTypes, AttendanceType, blackoutDatesError, blackoutForm, { dateTime, time, dayKey }, durationPresets, editing, editTechnician() (+21 more)

### Community 25 - "App Shell Navigation"
Cohesion: 0.07
Nodes (27): activeItem, activeSection, authUser, breadcrumbs, closeMenus(), collapseLabel, currentPath, handleKeydown() (+19 more)

### Community 26 - "plans modules permissions"
Cohesion: 0.11
Nodes (32): Dual Independent ACL (central vs web guard), SubscriptionModuleChanged event, TenantPlanSubscriber, Add-ons = modules with sellable_as_addon, ApplyScheduledSubscriptionChanges / subscriptions:apply-scheduled-changes, Central ACL (CentralUser, central guard), CentralAclSeeder, Runtime double gate (EnsureTenantHasModule + can:) (+24 more)

### Community 27 - "Attachments & Images"
Cohesion: 0.07
Nodes (5): SubscriptionChange, SupportRating, SupportTicketEvent, SupportTimeEntry, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 28 - "Imageable"
Cohesion: 0.09
Nodes (10): HasImage, Image, WithinTenantStorage, ImageStore, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Database\Eloquent\Relations\MorphOne, Illuminate\Translation\PotentiallyTranslatedString, Illuminate\Validation\Rules\File (+2 more)

### Community 29 - "ScheduleController"
Cohesion: 0.09
Nodes (7): SupportBusinessHour, SupportTechnician, ScheduleController, SaveAttendanceTypeRequest, SaveTechnicianRequest, UpdateBusinessHoursRequest, UpdateSupportSettingsRequest

### Community 30 - "Blade & Collections Rules"
Cohesion: 0.08
Nodes (28): Blade Components over @include, Blade Fragments, Blade Views Rules, View Composers, cursor() vs lazy(), Collections Rules, Higher-Order Collection Messages, lazyById (+20 more)

### Community 31 - "TypeScript Config"
Cohesion: 0.07
Nodes (28): DOM, DOM.Iterable, ESNext, resources/js/**/*.d.ts, resources/js/**/*.ts, resources/js/**/*.tsx, resources/js/**/*.vue, vite/client (+20 more)

### Community 32 - "Plans/Modules/Permissions Doc"
Cohesion: 0.07
Nodes (27): 10. Flujo de siembra de permisos hacia el tenant, 1. Catálogo central, 2. Addons = módulos existentes marcados como vendibles sueltos, 3. Estado comercial del tenant (central), 4. ACL del tenant (base de datos del tenant), 5. ACL central (personal de la plataforma), 6. Autorización en runtime: doble gate, 7. Enums vs catálogo dinámico (+19 more)

### Community 33 - "Tenant Header & Permissions"
Cohesion: 0.10
Nodes (22): { can }, props, tabs, TenantHeaderData, usePermissions(), can(), BadgeTone, subscriptionStatusTone() (+14 more)

### Community 34 - "Attachments & Images (2)"
Cohesion: 0.23
Nodes (7): CarbonImmutable, SupportTechnicianShift, Carbon\CarbonImmutable, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Concerns\HasUuids, Illuminate\Database\Eloquent\Model, Stancl\Tenancy\Database\Concerns\CentralConnection

### Community 35 - "Frontend Runtime Dependencies"
Cohesion: 0.07
Nodes (27): clsx, concurrently, date-fns, @inertiajs/vite, @inertiajs/vue3, dependencies, clsx, concurrently (+19 more)

### Community 36 - "Module Activation Events"
Cohesion: 0.14
Nodes (8): ModuleActivationAction, SubscriptionModuleChanged, SyncTenantModulePermissionsOnActivation, TenantModulePermissionSyncer, Illuminate\Contracts\Events\ShouldDispatchAfterCommit, Illuminate\Foundation\Events\Dispatchable, Illuminate\Queue\SerializesModels, Throwable

### Community 37 - "Modules & Permissions Catalog"
Cohesion: 0.11
Nodes (6): Module, ModulePermission, ModulePermissionFactory, GeneralModuleSeeder, Illuminate\Database\Eloquent\Relations\HasMany, GeneralPermissions

### Community 38 - "routing"
Cohesion: 0.09
Nodes (22): Routing Rules, Resource Controllers, Implicit Route Model Binding, Scoped Bindings, Thin Controllers, after() Custom Validation, Validation Rules, Form Request Classes (+14 more)

### Community 39 - "Support Availability Settings"
Cohesion: 0.18
Nodes (7): SupportAttendanceType, self, SupportSetting, CarbonImmutable, SupportAvailability, Illuminate\Support\Collection, thirtyMinuteType()

### Community 40 - "SKILL"
Cohesion: 0.09
Nodes (22): 10. Routing & Controllers → `rules/routing.md`, 11. HTTP Client → `rules/http-client.md`, 12. Events, Notifications & Mail → `rules/events-notifications.md`, `rules/mail.md`, 13. Error Handling → `rules/error-handling.md`, 14. Task Scheduling → `rules/scheduling.md`, 15. Architecture → `rules/architecture.md`, 16. Migrations → `rules/migrations.md`, 17. Collections → `rules/collections.md` (+14 more)

### Community 41 - "DatabaseSeeder"
Cohesion: 0.14
Nodes (9): SupportLimits, DatabaseSeeder, SupportModuleSeeder, TenantDatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, CentralDatabaseSeeder, GeneralDatabaseSeeder (+1 more)

### Community 42 - "CLAUDE"
Cohesion: 0.10
Nodes (22): Dependabot Config, Dependabot github-actions weekly group (5-day cooldown), Run Pint (composer lint), Linter Workflow (quality job), Format Frontend (npm run format), Lint Frontend (npm run lint), Run Type Analysis (composer types:check), Build Assets (npm run build) (+14 more)

### Community 43 - "StoreTenantRequest"
Cohesion: 0.12
Nodes (9): BillingPeriod, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, StoreTenantRequest, supportStaff(), supportTechnician(), supportTenant(), supportTenantUser() (+1 more)

### Community 44 - "CacheTenancyBootstrapper"
Cohesion: 0.12
Nodes (16): CacheTenancyBootstrapper, CacheManager, Illuminate\Cache\CacheManager, Illuminate\Contracts\Foundation\Application, Illuminate\Support\Facades\Cache, Spatie\Permission\PermissionRegistrar, Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper, Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper (+8 more)

### Community 45 - "CLAUDE (2)"
Cohesion: 0.09
Nodes (21): APIs & Eloquent Resources, Artisan, Deployment, Do Things the Laravel Way, Enums, Inertia, Inertia v3, Inertia + Vue (+13 more)

### Community 46 - "architecture"
Cohesion: 0.10
Nodes (19): Concurrency::run Parallel Execution, Context for Request-Scoped Data, defer() Post-Response Work, Dependency Injection, Architecture Rules, Architecture Best Practices, Code to Interfaces, Convention Over Configuration (+11 more)

### Community 47 - "events notifications"
Cohesion: 0.10
Nodes (20): Events Notifications Rules, Event Discovery, HasLocalePreference, afterCommit on Notifications, On-Demand Notifications, ShouldDispatchAfterCommit, assertQueued for Queued Mailables, Mail Rules (+12 more)

### Community 48 - "events notifications (2)"
Cohesion: 0.11
Nodes (19): Event Discovery, Events & Notifications Rules, afterCommit() on Notifications, On-Demand Notifications, ShouldDispatchAfterCommit, assertQueued() for Queued Mailables, Mail Rules, afterCommit() on Mailables (+11 more)

### Community 49 - "routing (2)"
Cohesion: 0.11
Nodes (18): Implicit Route Model Binding, Resource Controllers, Routing & Controllers Rules, Scoped Bindings for Nested Resources, Rule::when() Conditional Validation, Always Use validated(), Validation & Forms Rules, Keep Controllers Thin (+10 more)

### Community 50 - "migrations"
Cohesion: 0.10
Nodes (19): addSelect Subqueries, Compound Indexes matching orderBy, Conditional Aggregates, Advanced Queries Rules, setRelation to prevent circular N+1, whereIn + Subquery over whereHas, Eager Loading Relationships, constrained() Foreign Keys (+11 more)

### Community 51 - "SKILL (2)"
Cohesion: 0.10
Nodes (20): 10. Routing & Controllers → `rules/routing.md`, 11. HTTP Client → `rules/http-client.md`, 12. Events, Notifications & Mail → `rules/events-notifications.md`, `rules/mail.md`, 13. Error Handling → `rules/error-handling.md`, 14. Task Scheduling → `rules/scheduling.md`, 15. Architecture → `rules/architecture.md`, 16. Migrations → `rules/migrations.md`, 17. Collections → `rules/collections.md` (+12 more)

### Community 52 - "DB Performance Rules"
Cohesion: 0.13
Nodes (18): Compound Indexes Matching orderBy, setRelation() to Prevent Circular N+1, #[CollectedBy] Custom Collections, Collection Rules, cursor() vs lazy(), Higher-Order Messages, lazyById() When Updating, toQuery() for Bulk Operations (+10 more)

### Community 53 - "queue jobs"
Cohesion: 0.11
Nodes (19): Atomic Locks for Race Conditions, Http Client Rules, Explicit HTTP Timeouts, Http::fake in Tests, Request Pooling, Retry with Backoff, Queue Jobs Rules, Exponential Backoff (+11 more)

### Community 54 - "architecture (2)"
Cohesion: 0.12
Nodes (16): Architecture Rules, Context for Request-Scoped Data, defer() for Post-Response Work, Dependency Injection, Architecture Best Practices, Code to Interfaces, Convention Over Configuration, Default Sort by Descending (+8 more)

### Community 55 - "SKILL (3)"
Cohesion: 0.12
Nodes (17): Testing Rules, Event::fake After Factory Setup, Exceptions::fake, Factory States and Sequences, LazilyRefreshDatabase, Model Assertions, Architecture Testing (arch()), Pest Browser Testing (+9 more)

### Community 56 - "composer"
Cohesion: 0.11
Nodes (18): scripts, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-update-cmd, pre-package-uninstall, types:check (+10 more)

### Community 57 - "queue jobs (2)"
Cohesion: 0.12
Nodes (16): Retry with Backoff, Exponential Backoff, Horizon for Complex Queues, Always Implement failed(), Queue & Job Rules, retry_after Greater Than timeout, ShouldBeUnique, Batch Related Jobs (+8 more)

### Community 58 - "Agent Guidelines (AGENTS.md)"
Cohesion: 0.12
Nodes (16): APIs & Eloquent Resources, Artisan, Deployment, Do Things the Laravel Way, Inertia, Inertia v3, Laravel Boost, Laravel Pint Code Formatter (+8 more)

### Community 59 - "StoreModuleRequest"
Cohesion: 0.13
Nodes (5): Action, StoreModuleRequest, UpdateModuleRequest, CentralPermissions, SupportPermissions

### Community 60 - "EnsureTenantHasFeature"
Cohesion: 0.15
Nodes (6): EnsureTenantHasFeature, EnsureTenantHasModule, HandleAppearance, PreventAccessFromTenantDomains, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 61 - "FeatureController"
Cohesion: 0.18
Nodes (3): Feature, FeatureController, StoreFeatureRequest

### Community 62 - "SupportCalendar"
Cohesion: 0.20
Nodes (4): SupportBlackout, CarbonImmutable, SupportCalendar, Carbon\CarbonInterface

### Community 63 - "Central Form Requests"
Cohesion: 0.15
Nodes (5): Illuminate\Foundation\Http\FormRequest, PasswordResetLinkRequest, StorePlanRequest, StoreTimeEntryRequest, UpdateProfileRequest

### Community 64 - "Password & Registration Requests"
Cohesion: 0.12
Nodes (5): Illuminate\Validation\Rules\Password, NewPasswordRequest, UpdatePasswordRequest, NewPasswordRequest, UpdatePasswordRequest

### Community 65 - "http client"
Cohesion: 0.12
Nodes (15): Explicit Timeouts, HTTP Client Rules, Request Pooling, Event::fake() After Factory Setup, recycle() in Factories, Factory States and Sequences, LazilyRefreshDatabase Over RefreshDatabase, Model Assertions (+7 more)

### Community 66 - "SKILL (4)"
Cohesion: 0.16
Nodes (14): Browser Testing, Pest Testing 4 Skill, Architecture Testing, Assertions, Browser Test Example, Common Pitfalls, Datasets, Documentation (+6 more)

### Community 67 - "CLAUDE (3)"
Cohesion: 0.18
Nodes (16): AGENTS.md Agent Guidelines, Graphify query/path/explain/update workflow, Listings via spatie/laravel-query-builder + useListingFilters/Pagination.vue, UUID Primary Keys (UsesUuidPrimaryKey; Tenant id exception), Whole-table stats prop for StatCards, CLAUDE.md Project Guidelines, Enforced Morph Map (Relation::enforceMorphMap), Idempotent Seeders (+8 more)

### Community 69 - "composer (2)"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 70 - "composer (3)"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 71 - "composer (4)"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 72 - "SKILL (5)"
Cohesion: 0.18
Nodes (15): Inertia Vue Development Skill, <Link> Component, setLayoutProps / Layout Props, useForm Composable, useHttp Hook, usePoll Polling, Deferred Props, HTTP Requests (+7 more)

### Community 73 - "TenancyServiceProvider"
Cohesion: 0.18
Nodes (8): TenancyServiceProvider, Illuminate\Contracts\Http\Kernel, Illuminate\Support\ServiceProvider, Stancl\JobPipeline\JobPipeline, Stancl\Tenancy\Events, Stancl\Tenancy\Jobs, Stancl\Tenancy\Listeners, Stancl\Tenancy\Middleware

### Community 74 - "SEO & Home Controllers"
Cohesion: 0.13
Nodes (14): Modules\Central\Http\Controllers\Auth\AuthenticatedSessionController, Modules\Central\Http\Controllers\Auth\ConfirmablePasswordController, Modules\Central\Http\Controllers\Auth\EmailVerificationNotificationController, Modules\Central\Http\Controllers\Auth\EmailVerificationPromptController, Modules\Central\Http\Controllers\Auth\NewPasswordController, Modules\Central\Http\Controllers\Auth\PasswordController, Modules\Central\Http\Controllers\Auth\PasswordResetLinkController, Modules\Central\Http\Controllers\Auth\RegisteredUserController (+6 more)

### Community 75 - "SKILL (6)"
Cohesion: 0.14
Nodes (13): Basic Usage, Common Patterns, Common Pitfalls, CSS-First Configuration, Dark Mode, Documentation, Flexbox Layout, Grid Layout (+5 more)

### Community 77 - "SKILL (7)"
Cohesion: 0.14
Nodes (13): Basic Usage, Common Patterns, Common Pitfalls, CSS-First Configuration, Dark Mode, Documentation, Flexbox Layout, Grid Layout (+5 more)

### Community 79 - "DB Performance Rules (2)"
Cohesion: 0.15
Nodes (12): addSelect() Subqueries, Conditional Aggregates, whereIn + Subquery Over whereHas, Advanced Query Patterns, Create Dynamic Relationships via Subquery FK, Prefer `whereIn` + Subquery Over `whereHas`, Sometimes Two Simple Queries Beat One Complex Query, Use `addSelect()` Subqueries for Single Values from Has-Many (+4 more)

### Community 80 - "blade views"
Cohesion: 0.15
Nodes (9): @aware for Nested Props, Blade Components Over @include, Blade & Views Rules, @pushOnce, View Composers, Schedule Groups, Task Scheduling Rules, Laravel Best Practices Skill (+1 more)

### Community 81 - "error handling"
Cohesion: 0.15
Nodes (11): Error Handling Rules, Context on Exception Classes, Force JSON Error Rendering for API, ShouldntReport, Add Context to Exception Classes, Enable `dontReportDuplicates()`, Error Handling Best Practices, Exception Reporting and Rendering (+3 more)

### Community 82 - "security"
Cohesion: 0.22
Nodes (12): Security Rules, Audit Dependencies, Authorize Every Action, CSRF Protection, Encrypt Sensitive Database Fields, Escape Output to Prevent XSS, Keep Secrets Out of Code, Mass Assignment Protection (+4 more)

### Community 83 - "security (2)"
Cohesion: 0.22
Nodes (12): Security Rules, Encrypt Sensitive Fields, Audit Dependencies, CSRF Protection, Encrypt Sensitive Database Fields, Escape Output to Prevent XSS, Keep Secrets Out of Code, Mass Assignment Protection (+4 more)

### Community 84 - "SKILL (8)"
Cohesion: 0.15
Nodes (12): Basic Usage, Common Pitfalls, Documentation, Form Component (Recommended), Form Component Reset Props, Form Component With All Props, Form Handling, Inertia Vue Development (+4 more)

### Community 85 - "SyncTenantPermissions"
Cohesion: 0.31
Nodes (7): ApplyScheduledSubscriptionChanges, CloseResolvedSupportTickets, ExpireLapsedSubscriptions, SyncCentralPermissions, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 86 - "SupportTicketPresenter"
Cohesion: 0.33
Nodes (4): SetLocale, SupportTicketPresenter, Closure, Illuminate\Support\Facades\App

### Community 87 - "Polymorphic Attachments (2)"
Cohesion: 0.18
Nodes (5): HasAttachments, HasTenantAttachments, Attachable, SupportTicketMessage, Illuminate\Database\Eloquent\Relations\MorphMany

### Community 88 - "composer (5)"
Cohesion: 0.15
Nodes (12): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, Tests\\ (+4 more)

### Community 90 - "ModuleController"
Cohesion: 0.26
Nodes (4): ModuleController, Module, Modules\Central\Http\Requests\StoreModuleRequest, Modules\Central\Http\Requests\UpdateModuleRequest

### Community 92 - "WeeklyHoursEditor"
Cohesion: 0.22
Nodes (8): addRange(), copyToOpenDays(), isOpen(), model, rangesOf(), templates, toggleDay(), weekdays

### Community 93 - "Index"
Cohesion: 0.17
Nodes (12): ticketPriorityTone(), activeView, applyFilters(), assignee, { dateTime }, Filters, priority, props (+4 more)

### Community 94 - "eloquent"
Cohesion: 0.18
Nodes (10): Eloquent Rules, Local Scopes for Reusable Queries, Apply Global Scopes Sparingly, Avoid Hardcoded Table Names in Queries, Cast Date Columns Properly, Define Attribute Casts, Eloquent Best Practices, Use Correct Relationship Types (+2 more)

### Community 95 - "migrations (2)"
Cohesion: 0.20
Nodes (11): constrained() for Foreign Keys, Migration Rules, Mirror Defaults in Model $attributes, Reversible down() Methods, Add Indexes in the Migration, Generate Migrations with Artisan, Keep Migrations Focused, Migration Best Practices (+3 more)

### Community 96 - "error handling (2)"
Cohesion: 0.17
Nodes (11): Error Handling Rules, dontReportDuplicates, Force JSON Error Rendering for API, ShouldntReport, Add Context to Exception Classes, Enable `dontReportDuplicates()`, Error Handling Best Practices, Exception Reporting and Rendering (+3 more)

### Community 97 - "AGENTS"
Cohesion: 0.17
Nodes (12): Enums, Graphify, Inertia + Vue, Laravel first (check the framework before building anything), Listings, filters and pagination, Model IDs, Modules/Central (nwidart), Project-Specific Conventions (+4 more)

### Community 98 - "SEO & Home Controllers (2)"
Cohesion: 0.23
Nodes (4): InitializeTenancyOnTenantDomains, Illuminate\Support\Facades\Route, Stancl\Tenancy\Middleware\InitializeTenancyByDomain, Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains

### Community 99 - "Polymorphic Attachments (3)"
Cohesion: 0.20
Nodes (4): TenantAttachment, AttachmentPolicy, Illuminate\Database\Eloquent\Relations\MorphTo, Illuminate\Support\Facades\Gate

### Community 100 - "SKILL (9)"
Cohesion: 0.17
Nodes (11): Assertions, Basic Test Structure, Basic Usage, Common Pitfalls, Creating Tests, Datasets, Documentation, Mocking (+3 more)

### Community 101 - "composer (6)"
Cohesion: 0.17
Nodes (12): require, inertiajs/inertia-laravel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder, nwidart/laravel-modules, php (+4 more)

### Community 102 - "composer (7)"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/boost, laravel/pail, laravel/pao, laravel/pint, laravel/sail (+4 more)

### Community 103 - "2019 09 15 000010 create tenants table"
Cohesion: 0.20
Nodes (3): CreateTenantsTable, CreateDomainsTable, Illuminate\Database\Migrations\Migration

### Community 104 - "package"
Cohesion: 0.17
Nodes (12): devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, axios, postcss (+4 more)

### Community 105 - "global.d"
Cohesion: 0.20
Nodes (9): Auth, User, ComponentCustomProperties, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 106 - "SEO & Home Controllers (3)"
Cohesion: 0.25
Nodes (3): Illuminate\Foundation\Support\Providers\RouteServiceProvider, RouteServiceProvider, RouteServiceProvider

### Community 108 - "style"
Cohesion: 0.22
Nodes (9): Laravel Naming Conventions, Str & Arr Helpers, Conventions & Style Rules, Conventions & Style, Follow Laravel Naming Conventions, No Inline JS/CSS in Blade, No Unnecessary Comments, Prefer Shorter Readable Syntax (+1 more)

### Community 109 - "style (2)"
Cohesion: 0.20
Nodes (9): Style Rules, Laravel Naming Conventions, Str & Arr Helpers, Conventions & Style, Follow Laravel Naming Conventions, No Inline JS/CSS in Blade, No Unnecessary Comments, Prefer Shorter Readable Syntax (+1 more)

### Community 110 - "SKILL (10)"
Cohesion: 0.20
Nodes (9): Common Methods, Common Pitfalls, Documentation, Generate Routes, Import Patterns, Quick Reference, Verification, Wayfinder Development (+1 more)

### Community 111 - "SEO & Home Controllers (4)"
Cohesion: 0.33
Nodes (4): HomeController, SeoController, Controller, Illuminate\Http\Response

### Community 112 - "package (2)"
Cohesion: 0.20
Nodes (10): axios, devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, vite (+2 more)

### Community 113 - "SetLocale"
Cohesion: 0.20
Nodes (8): Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Spatie\Permission\Middleware\PermissionMiddleware, Spatie\Permission\Middleware\RoleMiddleware, Spatie\Permission\Middleware\RoleOrPermissionMiddleware, Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException

### Community 114 - "advanced queries"
Cohesion: 0.20
Nodes (9): Advanced Query Patterns, Create Dynamic Relationships via Subquery FK, Prefer `whereIn` + Subquery Over `whereHas`, Sometimes Two Simple Queries Beat One Complex Query, Use `addSelect()` Subqueries for Single Values from Has-Many, Use Compound Indexes Matching `orderBy` Column Order, Use Conditional Aggregates Instead of Multiple Count Queries, Use Correlated Subqueries for Has-Many Ordering (+1 more)

### Community 115 - "queue jobs (3)"
Cohesion: 0.20
Nodes (9): Always Implement `failed()`, Batch Related Jobs, Implement `ShouldBeUnique`, Queue & Job Best Practices, `retryUntil()` Needs `$tries = 0`, Set `retry_after` Greater Than `timeout`, Use Exponential Backoff, Use Horizon for Complex Queue Scenarios (+1 more)

### Community 116 - "EventServiceProvider"
Cohesion: 0.20
Nodes (4): Illuminate\Foundation\Support\Providers\EventServiceProvider, EventServiceProvider, EventServiceProvider, EventServiceProvider

### Community 117 - "package (3)"
Cohesion: 0.20
Nodes (10): devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, axios, postcss (+2 more)

### Community 118 - "config"
Cohesion: 0.22
Nodes (8): App::environment() Checks, Configuration Rules, Encrypted Env or External Secrets, env() Only in Config Files, Configuration Best Practices, Use `App::environment()` for Environment Checks, Use Constants and Language Files, Use Encrypted Env or External Secrets

### Community 119 - "config (2)"
Cohesion: 0.22
Nodes (8): App::environment Checks, Config Rules, Encrypted Env / External Secrets, env() Only in Config Files, Configuration Best Practices, Use `App::environment()` for Environment Checks, Use Constants and Language Files, Use Encrypted Env or External Secrets

### Community 120 - "caching"
Cohesion: 0.22
Nodes (8): Caching Best Practices, Configure Failover Cache Stores in Production, Use `Cache::add()` for Atomic Conditional Writes, Use `Cache::flexible()` for Stale-While-Revalidate, Use `Cache::memo()` to Avoid Redundant Hits Within a Request, Use `Cache::remember()` Instead of Manual Get/Put, Use Cache Tags to Invalidate Related Groups, Use `once()` for Per-Request Memoization

### Community 121 - "caching (2)"
Cohesion: 0.22
Nodes (8): Caching Best Practices, Configure Failover Cache Stores in Production, Use `Cache::add()` for Atomic Conditional Writes, Use `Cache::flexible()` for Stale-While-Revalidate, Use `Cache::memo()` to Avoid Redundant Hits Within a Request, Use `Cache::remember()` Instead of Manual Get/Put, Use Cache Tags to Invalidate Related Groups, Use `once()` for Per-Request Memoization

### Community 122 - "eloquent (2)"
Cohesion: 0.22
Nodes (8): Apply Global Scopes Sparingly, Avoid Hardcoded Table Names in Queries, Cast Date Columns Properly, Define Attribute Casts, Eloquent Best Practices, Use Correct Relationship Types, Use Local Scopes for Reusable Queries, Use `whereBelongsTo()` for Relationship Queries

### Community 123 - "TimeField"
Cohesion: 0.25
Nodes (7): attrs, isMounted, groupedSlots, model, pad(), time, blackoutRange()

### Community 124 - "useAppearance"
Cohesion: 0.50
Nodes (8): getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), setCookie(), updateTheme(), useAppearance(), updateAppearance()

### Community 125 - "caching (3)"
Cohesion: 0.29
Nodes (7): Atomic Locks for Race Conditions, Cache::add() Atomic Writes, Cache::flexible() Stale-While-Revalidate, Cache::memo(), Cache Tags, Caching Rules, once() Per-Request Memoization

### Community 126 - "Agent Guidelines (AGENTS.md) (2)"
Cohesion: 0.25
Nodes (8): Application Structure & Architecture, Conventions, Documentation Files, Foundational Context, Frontend Bundling, Laravel Boost Guidelines, Replies, Verification Scripts

### Community 127 - "blade views (2)"
Cohesion: 0.25
Nodes (7): Blade & Views Best Practices, Prefer Blade Components Over `@include`, Use `$attributes->merge()` in Component Templates, Use `@aware` for Deeply Nested Component Props, Use Blade Fragments for Partial Re-Renders (htmx/Turbo), Use `@pushOnce` for Per-Component Scripts, Use View Composers for Shared View Data

### Community 128 - "scheduling"
Cohesion: 0.25
Nodes (7): Task Scheduling Best Practices, Use `environments()` to Restrict Tasks, Use `onOneServer()` on Multi-Server Deployments, Use `runInBackground()` for Concurrent Long Tasks, Use Schedule Groups for Shared Configuration, Use `takeUntilTimeout()` for Time-Bounded Processing, Use `withoutOverlapping()` on Variable-Duration Tasks

### Community 129 - "testing"
Cohesion: 0.25
Nodes (7): Call `Event::fake()` After Factory Setup, Testing Best Practices, Use `Exceptions::fake()` to Assert Exception Reporting, Use Factory States and Sequences, Use `LazilyRefreshDatabase` Over `RefreshDatabase`, Use Model Assertions Over Raw Database Assertions, Use `recycle()` to Share Relationship Instances Across Factories

### Community 130 - "blade views (3)"
Cohesion: 0.25
Nodes (7): Blade & Views Best Practices, Prefer Blade Components Over `@include`, Use `$attributes->merge()` in Component Templates, Use `@aware` for Deeply Nested Component Props, Use Blade Fragments for Partial Re-Renders (htmx/Turbo), Use `@pushOnce` for Per-Component Scripts, Use View Composers for Shared View Data

### Community 131 - "scheduling (2)"
Cohesion: 0.25
Nodes (7): Task Scheduling Best Practices, Use `environments()` to Restrict Tasks, Use `onOneServer()` on Multi-Server Deployments, Use `runInBackground()` for Concurrent Long Tasks, Use Schedule Groups for Shared Configuration, Use `takeUntilTimeout()` for Time-Bounded Processing, Use `withoutOverlapping()` on Variable-Duration Tasks

### Community 132 - "testing (2)"
Cohesion: 0.25
Nodes (7): Call `Event::fake()` After Factory Setup, Testing Best Practices, Use `Exceptions::fake()` to Assert Exception Reporting, Use Factory States and Sequences, Use `LazilyRefreshDatabase` Over `RefreshDatabase`, Use Model Assertions Over Raw Database Assertions, Use `recycle()` to Share Relationship Instances Across Factories

### Community 133 - "composer (8)"
Cohesion: 0.25
Nodes (8): pestphp/pest-plugin, php-http/discovery, wikimedia/composer-merge-plugin, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 134 - "composer (9)"
Cohesion: 0.25
Nodes (8): ci:check, dev, Composer\\Config::disableProcessTimeout, npm run format:check, npm run lint:check, npm run types:check, npx concurrently -c \"#93c5fd,#c4b5fd,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1\" \"npm run dev\" --names='server,queue,vite, @test

### Community 135 - "composer (10)"
Cohesion: 0.25
Nodes (8): post-root-package-install, setup, composer install, npm install, npm run build, @php artisan key:generate, @php artisan migrate --force, @php -r \"file_exists('.env') || copy('.env.example', '.env');\

### Community 136 - "CentralServiceProvider"
Cohesion: 0.39
Nodes (5): Illuminate\Console\Scheduling\Schedule, CentralServiceProvider, GeneralServiceProvider, SupportServiceProvider, Nwidart\Modules\Support\ModuleServiceProvider

### Community 137 - "HTTP Controllers & Config (4)"
Cohesion: 0.36
Nodes (4): Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider, Laravel\Fortify\Events\RecoveryCodeReplaced, Laravel\Fortify\Fortify, TwoFactorChallengeController

### Community 138 - "caching (4)"
Cohesion: 0.33
Nodes (7): Cache::flexible Stale-While-Revalidate, Cache::memo, Cache::remember, Cache Tags, Caching Rules, Failover Cache Stores, once() Per-Request Memoization

### Community 139 - "collections"
Cohesion: 0.29
Nodes (6): Choose `cursor()` vs. `lazy()` Correctly, Collection Best Practices, Use `#[CollectedBy]` for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use `lazyById()` When Updating Records While Iterating, Use `toQuery()` for Bulk Operations on Collections

### Community 140 - "mail"
Cohesion: 0.29
Nodes (6): Implement `ShouldQueue` on the Mailable Class, Mail Best Practices, Separate Content Tests from Sending Tests, Use `afterCommit()` on Mailables Inside Transactions, Use `assertQueued()` Not `assertSent()` for Queued Mailables, Use Markdown Mailables for Transactional Emails

### Community 141 - "EnsureTenantIsActive"
Cohesion: 0.38
Nodes (3): TenantAccessBlockReason, EnsureTenantIsActive, Response

### Community 143 - "collections (2)"
Cohesion: 0.29
Nodes (6): Choose `cursor()` vs. `lazy()` Correctly, Collection Best Practices, Use `#[CollectedBy]` for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use `lazyById()` When Updating Records While Iterating, Use `toQuery()` for Bulk Operations on Collections

### Community 144 - "http client (2)"
Cohesion: 0.29
Nodes (6): Always Set Explicit Timeouts, Fake HTTP Calls in Tests, Handle Errors Explicitly, HTTP Client Best Practices, Use Request Pooling for Concurrent Requests, Use Retry with Backoff for External APIs

### Community 145 - "mail (2)"
Cohesion: 0.29
Nodes (6): Implement `ShouldQueue` on the Mailable Class, Mail Best Practices, Separate Content Tests from Sending Tests, Use `afterCommit()` on Mailables Inside Transactions, Use `assertQueued()` Not `assertSent()` for Queued Mailables, Use Markdown Mailables for Transactional Emails

### Community 146 - "useSidebar"
Cohesion: 0.33
Nodes (5): isCollapsed, isRestored, readStoredValue(), useSidebar(), restore()

### Community 147 - "SKILL (11)"
Cohesion: 0.33
Nodes (6): <Form> Component, @/actions and @/routes Imports, Wayfinder Development Skill, php artisan wayfinder:generate, Wayfinder + Inertia <Form>, wayfinder() Vite Plugin

### Community 148 - "SKILL (12)"
Cohesion: 0.33
Nodes (6): search-docs tool, CSS-First Configuration (@theme), Dark Mode Variants, Gap-based Spacing, Replaced v4 Utilities, Tailwind CSS Development Skill

### Community 149 - "SKILL (13)"
Cohesion: 0.33
Nodes (6): CSS-First Configuration (@theme), Dark Mode Variants, Tailwind CSS Development Skill, Gap-Based Spacing, @import "tailwindcss", Replaced v3 Utilities

### Community 150 - "plans modules permissions (2)"
Cohesion: 0.33
Nodes (6): Commercial Catalog (Plan, Module, Feature, LimitType), CatalogSeeder, Central Catalog (plans, plan_prices, modules, features, limit_types, module_permissions), Enums vs dynamic catalog, module_permissions blueprint catalog, Permission generation via Action/SpecialPermission enums + {Module}Permissions

### Community 151 - "composer (11)"
Cohesion: 0.33
Nodes (6): extra, laravel, merge-plugin, dont-discover, include, Modules/*/composer.json

### Community 153 - "package (4)"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 155 - "package (5)"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 156 - "package (6)"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 157 - "favicon"
Cohesion: 0.40
Nodes (6): favicon.svg (App Favicon), Amber Accent Dot (#F5A524), Brand Palette (navy #121A42, white, blue #5B9BF2, amber #F5A524), White Open Hexagon Outline, App Brand Mark (hexagon N with accent dot), Blue N Glyph (#5B9BF2)

### Community 158 - "SKILL (14)"
Cohesion: 0.40
Nodes (5): Basic Link Component, Client-Side Navigation, Link with Method, Prefetching, Programmatic Navigation

### Community 159 - "SKILL (15)"
Cohesion: 0.40
Nodes (5): Basic Test Structure, Basic Usage, Creating Tests, Running Tests, Test Organization

### Community 160 - "PlanLimitPivot"
Cohesion: 0.60
Nodes (3): PlanLimitPivot, SubscriptionLimitPivot, Illuminate\Database\Eloquent\Relations\Pivot

### Community 162 - "composer (12)"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 163 - "composer (13)"
Cohesion: 0.40
Nodes (5): test, @lint:check, @php artisan config:clear --ansi, @php artisan test, @types:check

### Community 164 - "logging"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 165 - "query 20260905 234652 determinar debilid"
Cohesion: 0.40
Nodes (4): Answer, Outcome, Q: Determinar debilidades para gestionar tenants empresariales y comercializar productos de software como firma electronica, ISO, privacidad y ensenanza, Source Nodes

### Community 167 - "Index (2)"
Cohesion: 0.40
Nodes (5): createTechnician(), hoursChanged, saveTechnician(), toHoursModel(), toShifts()

### Community 169 - "2026 09 26 214346 use morph aliases for "
Cohesion: 0.83
Nodes (3): down(), rename(), up()

### Community 170 - "2026 09 26 214346 use morph aliases for  (2)"
Cohesion: 0.83
Nodes (3): down(), rename(), up()

### Community 171 - "console"
Cohesion: 0.50
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 192 - "Index (3)"
Cohesion: 0.50
Nodes (4): format(), goToWeek(), onWeekPicked(), submitBlackout()

### Community 193 - "Index (4)"
Cohesion: 0.50
Nodes (4): addDays(), days, formatDay(), weekTitle

## Knowledge Gaps
- **892 isolated node(s):** `User`, `ComponentCustomProperties`, `ImportMeta`, `ImportMetaEnv`, `PermissionGroup` (+887 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1519 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **42 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Tenant` connect `Tenant & User Models (2)` to `Ticket Billing Enums`, `AppointmentCancelled`, `Tenant & User Models`, `HTTP Controllers & Config`, `Scheduled Subscription Changes`, `HTTP Controllers & Config (2)`, `RoleController`, `Identity & Activation Enums`, `Polymorphic Attachments`, `Support Appointments`, `Subscription Enums`, `Ticket Status & Events`, `Support Ticket Model (3)`, `Module Activation Events`, `StoreTenantRequest`, `CacheTenancyBootstrapper`, `EnsureTenantHasFeature`, `Support Ticket Model`, `SyncTenantPermissions`, `Support Ticket Model (2)`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **Why does `CentralUser` connect `Central Users & Auth` to `Ticket Billing Enums`, `AppointmentCancelled`, `Tenant & User Models`, `HTTP Controllers & Config`, `Scheduled Subscription Changes`, `HTTP Controllers & Config (2)`, `HTTP Controllers & Config (3)`, `RoleController`, `Identity & Activation Enums`, `Polymorphic Attachments`, `Support Appointments`, `Ticket Status & Events`, `Imageable`, `ScheduleController`, `Attachments & Images (2)`, `2026 09 26 214346 use morph aliases for `, `StoreTenantRequest`, `Support Ticket Model (2)`, `Polymorphic Attachments (3)`?**
  _High betweenness centrality (0.025) - this node is a cross-community bridge._
- **Why does `SupportTicket` connect `AppointmentCancelled` to `Ticket Billing Enums`, `Tenant & User Models`, `Scheduled Subscription Changes`, `HTTP Controllers & Config (2)`, `Central Users & Auth`, `Identity & Activation Enums`, `Polymorphic Attachments`, `Support Appointments`, `Ticket Status & Events`, `Attachments & Images`, `Support Ticket Model (3)`, `Attachments & Images (2)`, `Modules & Permissions Catalog`, `Support Availability Settings`, `SupportLinks`, `Support Ticket Model`, `SupportTicketPresenter`, `Polymorphic Attachments (2)`, `Support Ticket Model (2)`, `Polymorphic Attachments (3)`?**
  _High betweenness centrality (0.019) - this node is a cross-community bridge._
- **What connects `User`, `ComponentCustomProperties`, `ImportMeta` to the rest of the system?**
  _892 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Requester Ticket & Slot Picker` be split into smaller, more focused modules?**
  _Cohesion score 0.051360842844600525 - nodes in this community are weakly interconnected._
- **Should `UI Badges, Pagination & KPIs` be split into smaller, more focused modules?**
  _Cohesion score 0.060153776571687016 - nodes in this community are weakly interconnected._
- **Should `Ticket Billing Enums` be split into smaller, more focused modules?**
  _Cohesion score 0.07720782654680064 - nodes in this community are weakly interconnected._
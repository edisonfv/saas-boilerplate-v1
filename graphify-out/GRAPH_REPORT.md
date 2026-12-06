# Graph Report - summary-cards-optimization-22c20f  (2026-12-06)

## Corpus Check
- 4 files · ~137,937 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 3374 nodes · 6919 edges · 263 communities (162 shown, 30 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 103 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- UI Badges, Pagination & KPIs
- RoleController
- Requester Ticket & Slot Picker
- Central Form Requests
- App Shell Branding
- Support Appointments
- AppointmentCancelled
- Subscription Enums
- Attachments & Images (2)
- Page Chrome Components
- Inertia & Wayfinder Skills
- App Shell Navigation
- Modules & Permissions Catalog
- Profile Photo Upload
- Tenant & User Models (2)
- Tenant & User Models
- HTTP Controllers & Config (2)
- Polymorphic Attachments (3)
- Scheduled Subscription Changes
- Ticket Billing Enums
- HTTP Controllers & Config
- Tenant & User Models (2)
- Support Schedule Admin
- Tenant & User Models (2) (2)
- TenancyServiceProvider
- Scheduled Subscription Changes (2)
- Blade & Collections Rules
- Frontend Dev Dependencies
- TypeScript Config
- Ticket Status & Events
- Plans/Modules/Permissions Doc
- ScheduleController
- Support Appointments (2)
- SupportTicketPresenter
- Polymorphic Attachments
- Frontend Runtime Dependencies
- HTTP Controllers & Config (2)
- Support Availability Settings
- Central Users & Auth
- routing
- Tenant Header & Permissions
- plans modules permissions
- SKILL
- CLAUDE
- CLAUDE (2)
- architecture
- events notifications
- Identity & Activation Enums
- CacheTenancyBootstrapper
- DatabaseSeeder
- Password & Registration Requests
- events notifications (2)
- routing (2)
- migrations
- SyncTenantPermissions
- SKILL (2)
- DB Performance Rules
- queue jobs
- architecture (2)
- SKILL (3)
- composer
- queue jobs (2)
- Agent Guidelines (AGENTS.md)
- http client
- SKILL (4)
- CLAUDE (3)
- StoreTenantRequest
- package (2)
- composer (2)
- composer (3)
- package (3)
- composer (4)
- SKILL (5)
- EnsureTenantIsActive
- SEO & Home Controllers
- SKILL (6)
- Module Activation Events
- Imageable
- SKILL (7)
- useAppearance
- DB Performance Rules (2)
- blade views
- error handling
- security
- security (2)
- SKILL (8)
- HTTP Controllers & Config (3)
- RoleController (2)
- composer (5)
- ModuleController
- WeeklyHoursEditor
- Index
- eloquent
- migrations (2)
- error handling (2)
- AGENTS
- SKILL (9)
- composer (6)
- composer (7)
- package
- global.d
- Imageable (2)
- Imageable (3)
- Frontend Dev Dependencies (2)
- FeatureController
- style
- style (2)
- SKILL (10)
- StoreModuleRequest
- Ticket Status & Events (2)
- SEO & Home Controllers (4)
- SupportCalendar
- SetLocale
- advanced queries
- queue jobs (3)
- 0001 01 01 000000 create sessions table
- 2026 07 04 195817 create module permissi
- EventServiceProvider
- StoreTenantRequest (2)
- CentralLoginRequest
- config
- config (2)
- caching
- caching (2)
- eloquent (2)
- 2019 09 15 000010 create tenants table
- Frontend Dev Dependencies (3)
- TimeField
- caching (3)
- Agent Guidelines (AGENTS.md) (2)
- blade views (2)
- scheduling
- testing
- StoreModuleRequest (2)
- SupportLinks
- blade views (3)
- scheduling (2)
- testing (2)
- composer (8)
- composer (9)
- composer (10)
- CentralServiceProvider
- caching (4)
- collections
- mail
- collections (2)
- http client (2)
- mail (2)
- SEO & Home Controllers (2)
- HTTP Controllers & Config (4)
- LoginRequest
- App Shell Navigation (2)
- useSidebar
- SKILL (11)
- SKILL (12)
- SKILL (13)
- plans modules permissions (2)
- composer (11)
- SEO & Home Controllers (3)
- package (4)
- favicon
- SKILL (14)
- SKILL (15)
- PlanLimitPivot
- composer (12)
- composer (13)
- logging
- Central Form Requests (2)
- SEO & Home Controllers (3) (2)
- SEO & Home Controllers (5)
- Index (2)
- 2026 09 26 214346 use morph aliases for 
- 2026 09 26 214346 use morph aliases for  (2)
- console
- Central Form Requests (2)
- Support Ticket Model (2)
- Central Form Requests (3)
- Central Form Requests (4)
- Central Form Requests (5)
- Support Ticket Model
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
1. `SupportTicket` - 119 edges
2. `Tenant` - 119 edges
3. `CentralUser` - 77 edges
4. `User` - 69 edges
5. `SupportActor` - 54 edges
6. `Role` - 48 edges
7. `SupportTicketManager` - 48 edges
8. `TenantEntitlements` - 46 edges
9. `SupportAppointment` - 41 edges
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
- `createRoleTestTenant()` --calls--> `Tenant`  [EXTRACTED]
  tests/Feature/Tenant/RoleCrudTest.php → app/Models/Tenant.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Tenant commercial state model** — docs_architecture_plans_modules_permissions_subscriptions, docs_architecture_plans_modules_permissions_subscription_changes, docs_architecture_plans_modules_permissions_subscription_modules, docs_architecture_plans_modules_permissions_tenant_entitlements [EXTRACTED 1.00]
- **Typed frontend-to-backend wiring** — _agents_skills_wayfinder_development_skill_wayfinder_development, _agents_skills_inertia_vue_development_skill_inertia_vue_development, _agents_skills_inertia_vue_development_skill_form_component, _agents_skills_wayfinder_development_skill_actions_routes_imports [INFERRED 0.75]
- **Dispatch side effects after DB transaction commits** — _agents_skills_laravel_best_practices_rules_events_notifications_shoulddispatchaftercommit, _agents_skills_laravel_best_practices_rules_events_notifications_notification_aftercommit, _agents_skills_laravel_best_practices_rules_mail_mailable_aftercommit [INFERRED 0.85]
- **Memory-Efficient Large Dataset Iteration** — claude_skills_laravel_best_practices_rules_db_performance_chunk_large_datasets, _claude_skills_laravel_best_practices_rules_db_performance_cursor, _claude_skills_laravel_best_practices_rules_collections_cursor_vs_lazy, _claude_skills_laravel_best_practices_rules_collections_lazybyid [INFERRED 0.85]
- **N+1 Query Prevention** — _claude_skills_laravel_best_practices_rules_db_performance_eager_loading, _claude_skills_laravel_best_practices_rules_db_performance_prevent_lazy_loading, _claude_skills_laravel_best_practices_rules_advanced_queries_setrelation, _claude_skills_laravel_best_practices_rules_db_performance_withcount [INFERRED 0.85]
- **N+1 query prevention** — agents_skills_laravel_best_practices_rules_db_performance_always_eager_load_relationships, agents_skills_laravel_best_practices_rules_db_performance_prevent_lazy_loading_in_development, _agents_skills_laravel_best_practices_rules_advanced_queries_setrelation, _agents_skills_laravel_best_practices_rules_db_performance_withcount [INFERRED 0.85]
- **Module activation -> permission seeding -> entitlement invalidation** — agents_tenant_plan_subscriber, agents_subscription_module_changed, docs_architecture_plans_modules_permissions_tenant_module_permission_syncer, docs_architecture_plans_modules_permissions_invalidate_tenant_entitlements_cache, docs_architecture_plans_modules_permissions_tenant_entitlements_service, docs_architecture_plans_modules_permissions_tenant_acl [INFERRED 0.85]
- **After-Commit Dispatch in Transactions** — _claude_skills_laravel_best_practices_rules_events_notifications_shoulddispatchaftercommit, _claude_skills_laravel_best_practices_rules_events_notifications_notification_aftercommit, _claude_skills_laravel_best_practices_rules_mail_mailable_aftercommit [INFERRED 0.85]

## Communities (263 total, 30 thin omitted)

### Community 0 - "UI Badges, Pagination & KPIs"
Cohesion: 0.05
Nodes (53): BadgeTone, classes, props, toneClasses, attrs, classes, paths, props (+45 more)

### Community 1 - "RoleController"
Cohesion: 0.07
Nodes (20): Controller, Role, Illuminate\Support\Facades\DB, Inertia\Inertia, Inertia\Response, ConfirmablePasswordController, EmailVerificationPromptController, PasswordResetLinkController (+12 more)

### Community 2 - "Requester Ticket & Slot Picker"
Cohesion: 0.05
Nodes (51): { date, time }, props, RequesterTicket, emit, props, selectDate(), selected, selectType() (+43 more)

### Community 3 - "Central Form Requests"
Cohesion: 0.05
Nodes (16): Illuminate\Foundation\Http\FormRequest, Illuminate\Validation\Rule, ProfileUpdateRequest, StorePlanRequest, StoreRoleRequest, BookAppointmentRequest, StoreBlackoutRequest, UpdateTicketBillingRequest (+8 more)

### Community 4 - "App Shell Branding"
Cohesion: 0.05
Nodes (41): appName, markSizes, wordSizes, { t }, brand, props, context, { date } (+33 more)

### Community 5 - "Support Appointments"
Cohesion: 0.08
Nodes (11): SupportTicket, SupportActor, Illuminate\Database\Eloquent\Builder, Illuminate\Http\RedirectResponse, Illuminate\Pagination\LengthAwarePaginator, AppointmentController, ReportController, TicketActionController (+3 more)

### Community 6 - "AppointmentCancelled"
Cohesion: 0.07
Nodes (20): SupportTicketMessage, AppointmentBooked, MailMessage, AppointmentCancelled, MailMessage, MailMessage, RequesterReplied, MailMessage (+12 more)

### Community 7 - "Subscription Enums"
Cohesion: 0.07
Nodes (13): BillingPeriod, SubscriptionStatus, Feature, Plan, PlanPrice, ModulePriceFactory, PlanPriceFactory, CatalogSeeder (+5 more)

### Community 8 - "Attachments & Images (2)"
Cohesion: 0.11
Nodes (14): SubscriptionModule, SupportBlackout, SupportBusinessHour, SupportRating, SupportTechnicianShift, SupportTicketEvent, SupportTimeEntry, Carbon\CarbonImmutable (+6 more)

### Community 9 - "Page Chrome Components"
Cohesion: 0.08
Nodes (28): { t }, { t }, { t }, sections, props, props, props, props (+20 more)

### Community 10 - "Inertia & Wayfinder Skills"
Cohesion: 0.05
Nodes (46): Inertia Vue Development Skill, Inertia <Form> Component, Layout Props (setLayoutProps), Link Prefetching, useForm Composable, useHttp Standalone HTTP Requests, @/actions Imports, Wayfinder Development Skill (+38 more)

### Community 11 - "App Shell Navigation"
Cohesion: 0.06
Nodes (38): activeItem, activeSection, authUser, breadcrumbs, closeMenus(), collapseLabel, currentPath, handleKeydown() (+30 more)

### Community 12 - "Modules & Permissions Catalog"
Cohesion: 0.06
Nodes (15): ModuleSource, Module, CentralUserFactory, FeatureFactory, LimitTypeFactory, ModuleFactory, static, ModulePermissionFactory (+7 more)

### Community 13 - "Profile Photo Upload"
Cohesion: 0.07
Nodes (30): fileInput, form, isRemoving, props, { t }, initials, props, Replacements (+22 more)

### Community 14 - "Tenant & User Models (2)"
Cohesion: 0.08
Nodes (20): TicketBillingMode, TicketBillingStatus, Tenant, CarbonImmutable, SupportUsage, TenantPresenter, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail (+12 more)

### Community 15 - "Tenant & User Models"
Cohesion: 0.09
Nodes (14): User, TenantUserInvited, SupportTicketPolicy, UserPolicy, TenantUserInvitations, Illuminate\Auth\Access\Response, Laravel\Fortify\TwoFactorAuthenticatable, UserController (+6 more)

### Community 16 - "HTTP Controllers & Config (2)"
Cohesion: 0.08
Nodes (14): HandleInertiaRequests, Illuminate\Http\Request, Inertia\Middleware, Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication, Laravel\Fortify\Actions\DisableTwoFactorAuthentication, Laravel\Fortify\Actions\EnableTwoFactorAuthentication, Laravel\Fortify\Actions\GenerateNewRecoveryCodes, EmailVerificationNotificationController (+6 more)

### Community 17 - "Polymorphic Attachments (3)"
Cohesion: 0.07
Nodes (16): Attachment, HasAttachments, HasTenantAttachments, Attachable, TenantAttachment, AttachmentPolicy, Illuminate\Database\Eloquent\Attributes\Table, Illuminate\Database\Eloquent\Attributes\UsePolicy (+8 more)

### Community 18 - "Scheduled Subscription Changes"
Cohesion: 0.12
Nodes (12): SubscriptionModuleChanged, SupportLimits, TenantProvisioner, Illuminate\Contracts\Events\ShouldDispatchAfterCommit, Illuminate\Database\Eloquent\Relations\Relation, Illuminate\Foundation\Events\Dispatchable, Illuminate\Http\UploadedFile, Illuminate\Queue\SerializesModels (+4 more)

### Community 19 - "Ticket Billing Enums"
Cohesion: 0.13
Nodes (12): TicketCategory, TicketChannel, TicketPriority, AttachmentStore, OpenTicketData, SupportTicketFactory, Illuminate\Notifications\AnonymousNotifiable, StoreSupportTicketRequest (+4 more)

### Community 20 - "HTTP Controllers & Config"
Cohesion: 0.07
Nodes (14): Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Support\Facades\Log, VerifyEmailController, TenantImpersonationController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, InvitationController (+6 more)

### Community 21 - "Tenant & User Models (2)"
Cohesion: 0.08
Nodes (14): UsesUuidPrimaryKey, Imageable, Domain, ModulePermission, ModulePrice, SubscriptionChange, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Hidden (+6 more)

### Community 22 - "Support Schedule Admin"
Cohesion: 0.06
Nodes (29): activeTypes, AttendanceType, blackoutDatesError, blackoutForm, { dateTime, time, dayKey }, durationPresets, editing, editTechnician() (+21 more)

### Community 23 - "Tenant & User Models (2) (2)"
Cohesion: 0.09
Nodes (6): EnsureTenantHasFeature, EnsureTenantHasModule, InvalidateTenantEntitlementsCache, SupportSla, TenantEntitlements, TenantLimitGuard

### Community 24 - "TenancyServiceProvider"
Cohesion: 0.08
Nodes (17): AppServiceProvider, TenancyServiceProvider, Illuminate\Auth\Events\Registered, Illuminate\Auth\Events\Verified, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Contracts\Auth\CanResetPassword, Illuminate\Contracts\Http\Kernel, Illuminate\Support\Facades\Date (+9 more)

### Community 25 - "Scheduled Subscription Changes (2)"
Cohesion: 0.12
Nodes (10): SubscriptionChangeStatus, SubscriptionChangeType, TenantLimitExceeded, Subscription, CarbonImmutable, TenantPlanSubscriber, SubscriptionChangeFactory, RuntimeException (+2 more)

### Community 26 - "Blade & Collections Rules"
Cohesion: 0.08
Nodes (28): Blade Components over @include, Blade Fragments, Blade Views Rules, View Composers, cursor() vs lazy(), Collections Rules, Higher-Order Collection Messages, lazyById (+20 more)

### Community 27 - "Frontend Dev Dependencies"
Cohesion: 0.07
Nodes (29): eslint, eslint-config-prettier, eslint-import-resolver-typescript, @eslint/js, eslint-plugin-import, eslint-plugin-vue, @laravel/vite-plugin-wayfinder, devDependencies (+21 more)

### Community 28 - "TypeScript Config"
Cohesion: 0.07
Nodes (28): DOM, DOM.Iterable, ESNext, resources/js/**/*.d.ts, resources/js/**/*.ts, resources/js/**/*.tsx, resources/js/**/*.vue, vite/client (+20 more)

### Community 29 - "Ticket Status & Events"
Cohesion: 0.20
Nodes (4): TicketEventType, TicketStatus, SupportTicketManager, Illuminate\Database\ConnectionInterface

### Community 30 - "Plans/Modules/Permissions Doc"
Cohesion: 0.07
Nodes (27): 10. Flujo de siembra de permisos hacia el tenant, 1. Catálogo central, 2. Addons = módulos existentes marcados como vendibles sueltos, 3. Estado comercial del tenant (central), 4. ACL del tenant (base de datos del tenant), 5. ACL central (personal de la plataforma), 6. Autorización en runtime: doble gate, 7. Enums vs catálogo dinámico (+19 more)

### Community 31 - "ScheduleController"
Cohesion: 0.10
Nodes (5): ScheduleController, SaveAttendanceTypeRequest, SaveTechnicianRequest, UpdateBusinessHoursRequest, UpdateSupportSettingsRequest

### Community 32 - "Support Appointments (2)"
Cohesion: 0.15
Nodes (4): AppointmentStatus, SupportAppointment, SupportBookingManager, DomainException

### Community 33 - "SupportTicketPresenter"
Cohesion: 0.15
Nodes (10): HandleAppearance, InitializeTenancyOnTenantDomains, PreventAccessFromTenantDomains, SetLocale, SupportTicketPresenter, Closure, Illuminate\Support\Facades\App, Illuminate\Support\Facades\View (+2 more)

### Community 34 - "Polymorphic Attachments"
Cohesion: 0.12
Nodes (10): Image, TenantStorage, Illuminate\Database\Eloquent\Relations\HasOne, Illuminate\Validation\Rules\File, Stancl\Tenancy\Contracts\TenantWithDatabase, Stancl\Tenancy\Database\Concerns\HasDatabase, Stancl\Tenancy\Database\Concerns\HasDomains, TenantEntitlements (+2 more)

### Community 35 - "Frontend Runtime Dependencies"
Cohesion: 0.07
Nodes (27): clsx, concurrently, date-fns, @inertiajs/vite, @inertiajs/vue3, dependencies, clsx, concurrently (+19 more)

### Community 36 - "HTTP Controllers & Config (2)"
Cohesion: 0.11
Nodes (12): Illuminate\Auth\EloquentUserProvider, Illuminate\Auth\Events\Lockout, Illuminate\Auth\Events\PasswordReset, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Hash, Illuminate\Support\Facades\Password, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Str (+4 more)

### Community 37 - "Support Availability Settings"
Cohesion: 0.19
Nodes (7): SupportAttendanceType, SupportSetting, SupportTechnician, CarbonImmutable, SupportAvailability, Carbon\CarbonInterface, thirtyMinuteType()

### Community 38 - "Central Users & Auth"
Cohesion: 0.13
Nodes (11): CentralUser, CentralAclSeeder, Illuminate\Foundation\Auth\User, featureManager(), limitTypeManager(), moduleManager(), planManager(), roleManager() (+3 more)

### Community 39 - "routing"
Cohesion: 0.09
Nodes (22): Routing Rules, Resource Controllers, Implicit Route Model Binding, Scoped Bindings, Thin Controllers, after() Custom Validation, Validation Rules, Form Request Classes (+14 more)

### Community 40 - "Tenant Header & Permissions"
Cohesion: 0.11
Nodes (19): { can }, props, tabs, TenantHeaderData, usePermissions(), can(), BadgeTone, subscriptionStatusTone() (+11 more)

### Community 41 - "plans modules permissions"
Cohesion: 0.14
Nodes (23): Dual Independent ACL (central vs web guard), SubscriptionModuleChanged event, TenantPlanSubscriber, Add-ons = modules with sellable_as_addon, ApplyScheduledSubscriptionChanges / subscriptions:apply-scheduled-changes, Central ACL (CentralUser, central guard), CentralAclSeeder, Runtime double gate (EnsureTenantHasModule + can:) (+15 more)

### Community 42 - "SKILL"
Cohesion: 0.09
Nodes (22): 10. Routing & Controllers → `rules/routing.md`, 11. HTTP Client → `rules/http-client.md`, 12. Events, Notifications & Mail → `rules/events-notifications.md`, `rules/mail.md`, 13. Error Handling → `rules/error-handling.md`, 14. Task Scheduling → `rules/scheduling.md`, 15. Architecture → `rules/architecture.md`, 16. Migrations → `rules/migrations.md`, 17. Collections → `rules/collections.md` (+14 more)

### Community 43 - "CLAUDE"
Cohesion: 0.10
Nodes (22): Dependabot Config, Dependabot github-actions weekly group (5-day cooldown), Run Pint (composer lint), Linter Workflow (quality job), Format Frontend (npm run format), Lint Frontend (npm run lint), Run Type Analysis (composer types:check), Build Assets (npm run build) (+14 more)

### Community 44 - "CLAUDE (2)"
Cohesion: 0.09
Nodes (21): APIs & Eloquent Resources, Artisan, Deployment, Do Things the Laravel Way, Enums, Inertia, Inertia v3, Inertia + Vue (+13 more)

### Community 45 - "architecture"
Cohesion: 0.10
Nodes (19): Concurrency::run Parallel Execution, Context for Request-Scoped Data, defer() Post-Response Work, Dependency Injection, Architecture Rules, Architecture Best Practices, Code to Interfaces, Convention Over Configuration (+11 more)

### Community 46 - "events notifications"
Cohesion: 0.10
Nodes (20): Events Notifications Rules, Event Discovery, HasLocalePreference, afterCommit on Notifications, On-Demand Notifications, ShouldDispatchAfterCommit, assertQueued for Queued Mailables, Mail Rules (+12 more)

### Community 47 - "Identity & Activation Enums"
Cohesion: 0.11
Nodes (6): Gender, IdentityDocumentType, ModuleActivationAction, CarbonImmutable, SalesPeriod, Spatie\Enum\Laravel\Enum

### Community 48 - "CacheTenancyBootstrapper"
Cohesion: 0.13
Nodes (15): CacheTenancyBootstrapper, CacheManager, Illuminate\Cache\CacheManager, Illuminate\Contracts\Foundation\Application, Spatie\Permission\PermissionRegistrar, Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper, Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper, Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper (+7 more)

### Community 49 - "DatabaseSeeder"
Cohesion: 0.16
Nodes (9): DatabaseSeeder, GeneralModuleSeeder, SupportModuleSeeder, TenantDatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, CentralDatabaseSeeder, GeneralDatabaseSeeder (+1 more)

### Community 50 - "Password & Registration Requests"
Cohesion: 0.10
Nodes (6): Illuminate\Validation\Rules\Password, NewPasswordRequest, UpdatePasswordRequest, AcceptInvitationRequest, NewPasswordRequest, UpdatePasswordRequest

### Community 51 - "events notifications (2)"
Cohesion: 0.11
Nodes (19): Event Discovery, Events & Notifications Rules, afterCommit() on Notifications, On-Demand Notifications, ShouldDispatchAfterCommit, assertQueued() for Queued Mailables, Mail Rules, afterCommit() on Mailables (+11 more)

### Community 52 - "routing (2)"
Cohesion: 0.11
Nodes (18): Implicit Route Model Binding, Resource Controllers, Routing & Controllers Rules, Scoped Bindings for Nested Resources, Rule::when() Conditional Validation, Always Use validated(), Validation & Forms Rules, Keep Controllers Thin (+10 more)

### Community 53 - "migrations"
Cohesion: 0.10
Nodes (19): addSelect Subqueries, Compound Indexes matching orderBy, Conditional Aggregates, Advanced Queries Rules, setRelation to prevent circular N+1, whereIn + Subquery over whereHas, Eager Loading Relationships, constrained() Foreign Keys (+11 more)

### Community 54 - "SyncTenantPermissions"
Cohesion: 0.17
Nodes (9): ApplyScheduledSubscriptionChanges, CloseResolvedSupportTickets, ExpireLapsedSubscriptions, SyncCentralPermissions, Module, SyncTenantPermissions, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature (+1 more)

### Community 55 - "SKILL (2)"
Cohesion: 0.10
Nodes (20): 10. Routing & Controllers → `rules/routing.md`, 11. HTTP Client → `rules/http-client.md`, 12. Events, Notifications & Mail → `rules/events-notifications.md`, `rules/mail.md`, 13. Error Handling → `rules/error-handling.md`, 14. Task Scheduling → `rules/scheduling.md`, 15. Architecture → `rules/architecture.md`, 16. Migrations → `rules/migrations.md`, 17. Collections → `rules/collections.md` (+12 more)

### Community 56 - "DB Performance Rules"
Cohesion: 0.13
Nodes (18): Compound Indexes Matching orderBy, setRelation() to Prevent Circular N+1, #[CollectedBy] Custom Collections, Collection Rules, cursor() vs lazy(), Higher-Order Messages, lazyById() When Updating, toQuery() for Bulk Operations (+10 more)

### Community 57 - "queue jobs"
Cohesion: 0.11
Nodes (19): Atomic Locks for Race Conditions, Http Client Rules, Explicit HTTP Timeouts, Http::fake in Tests, Request Pooling, Retry with Backoff, Queue Jobs Rules, Exponential Backoff (+11 more)

### Community 58 - "architecture (2)"
Cohesion: 0.12
Nodes (16): Architecture Rules, Context for Request-Scoped Data, defer() for Post-Response Work, Dependency Injection, Architecture Best Practices, Code to Interfaces, Convention Over Configuration, Default Sort by Descending (+8 more)

### Community 59 - "SKILL (3)"
Cohesion: 0.12
Nodes (17): Testing Rules, Event::fake After Factory Setup, Exceptions::fake, Factory States and Sequences, LazilyRefreshDatabase, Model Assertions, Architecture Testing (arch()), Pest Browser Testing (+9 more)

### Community 60 - "composer"
Cohesion: 0.11
Nodes (18): scripts, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-update-cmd, pre-package-uninstall, types:check (+10 more)

### Community 61 - "queue jobs (2)"
Cohesion: 0.12
Nodes (16): Retry with Backoff, Exponential Backoff, Horizon for Complex Queues, Always Implement failed(), Queue & Job Rules, retry_after Greater Than timeout, ShouldBeUnique, Batch Related Jobs (+8 more)

### Community 62 - "Agent Guidelines (AGENTS.md)"
Cohesion: 0.12
Nodes (16): APIs & Eloquent Resources, Artisan, Deployment, Do Things the Laravel Way, Inertia, Inertia v3, Laravel Boost, Laravel Pint Code Formatter (+8 more)

### Community 63 - "http client"
Cohesion: 0.12
Nodes (15): Explicit Timeouts, HTTP Client Rules, Request Pooling, Event::fake() After Factory Setup, recycle() in Factories, Factory States and Sequences, LazilyRefreshDatabase Over RefreshDatabase, Model Assertions (+7 more)

### Community 64 - "SKILL (4)"
Cohesion: 0.16
Nodes (14): Browser Testing, Pest Testing 4 Skill, Architecture Testing, Assertions, Browser Test Example, Common Pitfalls, Datasets, Documentation (+6 more)

### Community 65 - "CLAUDE (3)"
Cohesion: 0.18
Nodes (16): AGENTS.md Agent Guidelines, Graphify query/path/explain/update workflow, Listings via spatie/laravel-query-builder + useListingFilters/Pagination.vue, UUID Primary Keys (UsesUuidPrimaryKey; Tenant id exception), Whole-table stats prop for StatCards, CLAUDE.md Project Guidelines, Enforced Morph Map (Relation::enforceMorphMap), Idempotent Seeders (+8 more)

### Community 66 - "StoreTenantRequest"
Cohesion: 0.18
Nodes (4): BillingPeriod, TenantController, StoreTenantRequest, supportTenant()

### Community 67 - "package (2)"
Cohesion: 0.12
Nodes (15): axios, devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, vite (+7 more)

### Community 68 - "composer (2)"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 69 - "composer (3)"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 70 - "package (3)"
Cohesion: 0.12
Nodes (15): devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, axios, postcss (+7 more)

### Community 71 - "composer (4)"
Cohesion: 0.12
Nodes (15): authors, autoload, autoload-dev, psr-4, psr-4, description, extra, laravel (+7 more)

### Community 72 - "SKILL (5)"
Cohesion: 0.18
Nodes (15): Inertia Vue Development Skill, <Link> Component, setLayoutProps / Layout Props, useForm Composable, useHttp Hook, usePoll Polling, Deferred Props, HTTP Requests (+7 more)

### Community 73 - "EnsureTenantIsActive"
Cohesion: 0.18
Nodes (4): TenantAccessBlockReason, TenantStatus, EnsureTenantIsActive, Response

### Community 74 - "SEO & Home Controllers"
Cohesion: 0.13
Nodes (14): Modules\Central\Http\Controllers\Auth\AuthenticatedSessionController, Modules\Central\Http\Controllers\Auth\ConfirmablePasswordController, Modules\Central\Http\Controllers\Auth\EmailVerificationNotificationController, Modules\Central\Http\Controllers\Auth\EmailVerificationPromptController, Modules\Central\Http\Controllers\Auth\NewPasswordController, Modules\Central\Http\Controllers\Auth\PasswordController, Modules\Central\Http\Controllers\Auth\PasswordResetLinkController, Modules\Central\Http\Controllers\Auth\RegisteredUserController (+6 more)

### Community 75 - "SKILL (6)"
Cohesion: 0.14
Nodes (13): Basic Usage, Common Patterns, Common Pitfalls, CSS-First Configuration, Dark Mode, Documentation, Flexbox Layout, Grid Layout (+5 more)

### Community 76 - "Module Activation Events"
Cohesion: 0.21
Nodes (5): SyncTenantModulePermissionsOnActivation, TenantModulePermissionSyncer, Illuminate\Support\Collection, Illuminate\Support\Facades\Cache, Throwable

### Community 77 - "Imageable"
Cohesion: 0.22
Nodes (4): ImageStore, ProfilePhotoController, UpdateProfilePhotoRequest, ProfilePhotoController

### Community 78 - "SKILL (7)"
Cohesion: 0.14
Nodes (13): Basic Usage, Common Patterns, Common Pitfalls, CSS-First Configuration, Dark Mode, Documentation, Flexbox Layout, Grid Layout (+5 more)

### Community 79 - "useAppearance"
Cohesion: 0.27
Nodes (12): { appearance, updateAppearance }, options, { t }, Appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery() (+4 more)

### Community 80 - "DB Performance Rules (2)"
Cohesion: 0.15
Nodes (12): addSelect() Subqueries, Conditional Aggregates, whereIn + Subquery Over whereHas, Advanced Query Patterns, Create Dynamic Relationships via Subquery FK, Prefer `whereIn` + Subquery Over `whereHas`, Sometimes Two Simple Queries Beat One Complex Query, Use `addSelect()` Subqueries for Single Values from Has-Many (+4 more)

### Community 81 - "blade views"
Cohesion: 0.15
Nodes (9): @aware for Nested Props, Blade Components Over @include, Blade & Views Rules, @pushOnce, View Composers, Schedule Groups, Task Scheduling Rules, Laravel Best Practices Skill (+1 more)

### Community 82 - "error handling"
Cohesion: 0.15
Nodes (11): Error Handling Rules, Context on Exception Classes, Force JSON Error Rendering for API, ShouldntReport, Add Context to Exception Classes, Enable `dontReportDuplicates()`, Error Handling Best Practices, Exception Reporting and Rendering (+3 more)

### Community 83 - "security"
Cohesion: 0.22
Nodes (12): Security Rules, Audit Dependencies, Authorize Every Action, CSRF Protection, Encrypt Sensitive Database Fields, Escape Output to Prevent XSS, Keep Secrets Out of Code, Mass Assignment Protection (+4 more)

### Community 84 - "security (2)"
Cohesion: 0.22
Nodes (12): Security Rules, Encrypt Sensitive Fields, Audit Dependencies, CSRF Protection, Encrypt Sensitive Database Fields, Escape Output to Prevent XSS, Keep Secrets Out of Code, Mass Assignment Protection (+4 more)

### Community 85 - "SKILL (8)"
Cohesion: 0.15
Nodes (12): Basic Usage, Common Pitfalls, Documentation, Form Component (Recommended), Form Component Reset Props, Form Component With All Props, Form Handling, Inertia Vue Development (+4 more)

### Community 86 - "HTTP Controllers & Config (3)"
Cohesion: 0.22
Nodes (3): LimitType, LimitTypeController, StoreLimitTypeRequest

### Community 87 - "RoleController (2)"
Cohesion: 0.21
Nodes (5): Permission, CentralPermissionSyncer, CentralPermissions, Spatie\Permission\DefaultTeamResolver, Spatie\Permission\Models\Permission

### Community 88 - "composer (5)"
Cohesion: 0.15
Nodes (12): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, Tests\\ (+4 more)

### Community 89 - "ModuleController"
Cohesion: 0.26
Nodes (4): ModuleController, Module, Modules\Central\Http\Requests\StoreModuleRequest, Modules\Central\Http\Requests\UpdateModuleRequest

### Community 90 - "WeeklyHoursEditor"
Cohesion: 0.22
Nodes (8): addRange(), copyToOpenDays(), isOpen(), model, rangesOf(), templates, toggleDay(), weekdays

### Community 91 - "Index"
Cohesion: 0.17
Nodes (12): ticketPriorityTone(), activeView, applyFilters(), assignee, { dateTime }, Filters, priority, props (+4 more)

### Community 92 - "eloquent"
Cohesion: 0.18
Nodes (10): Eloquent Rules, Local Scopes for Reusable Queries, Apply Global Scopes Sparingly, Avoid Hardcoded Table Names in Queries, Cast Date Columns Properly, Define Attribute Casts, Eloquent Best Practices, Use Correct Relationship Types (+2 more)

### Community 93 - "migrations (2)"
Cohesion: 0.20
Nodes (11): constrained() for Foreign Keys, Migration Rules, Mirror Defaults in Model $attributes, Reversible down() Methods, Add Indexes in the Migration, Generate Migrations with Artisan, Keep Migrations Focused, Migration Best Practices (+3 more)

### Community 94 - "error handling (2)"
Cohesion: 0.17
Nodes (11): Error Handling Rules, dontReportDuplicates, Force JSON Error Rendering for API, ShouldntReport, Add Context to Exception Classes, Enable `dontReportDuplicates()`, Error Handling Best Practices, Exception Reporting and Rendering (+3 more)

### Community 95 - "AGENTS"
Cohesion: 0.17
Nodes (12): Enums, Graphify, Inertia + Vue, Laravel first (check the framework before building anything), Listings, filters and pagination, Model IDs, Modules/Central (nwidart), Project-Specific Conventions (+4 more)

### Community 96 - "SKILL (9)"
Cohesion: 0.17
Nodes (11): Assertions, Basic Test Structure, Basic Usage, Common Pitfalls, Creating Tests, Datasets, Documentation, Mocking (+3 more)

### Community 97 - "composer (6)"
Cohesion: 0.17
Nodes (12): require, inertiajs/inertia-laravel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder, nwidart/laravel-modules, php (+4 more)

### Community 98 - "composer (7)"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/boost, laravel/pail, laravel/pao, laravel/pint, laravel/sail (+4 more)

### Community 99 - "package"
Cohesion: 0.17
Nodes (12): devDependencies, axios, laravel-vite-plugin, postcss, sass, vite, axios, postcss (+4 more)

### Community 100 - "global.d"
Cohesion: 0.20
Nodes (9): Auth, User, ComponentCustomProperties, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 101 - "Imageable (2)"
Cohesion: 0.22
Nodes (4): HasImage, self, Illuminate\Database\Eloquent\Relations\MorphOne, static

### Community 102 - "Imageable (3)"
Cohesion: 0.22
Nodes (4): WithinTenantStorage, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Translation\PotentiallyTranslatedString, UpdateProfilePhotoRequest

### Community 103 - "Frontend Dev Dependencies (2)"
Cohesion: 0.18
Nodes (10): lightningcss-linux-x64-gnu, optionalDependencies, lightningcss-linux-x64-gnu, @rollup/rollup-linux-x64-gnu, @tailwindcss/oxide-linux-x64-gnu, private, $schema, type (+2 more)

### Community 105 - "style"
Cohesion: 0.22
Nodes (9): Laravel Naming Conventions, Str & Arr Helpers, Conventions & Style Rules, Conventions & Style, Follow Laravel Naming Conventions, No Inline JS/CSS in Blade, No Unnecessary Comments, Prefer Shorter Readable Syntax (+1 more)

### Community 106 - "style (2)"
Cohesion: 0.20
Nodes (9): Style Rules, Laravel Naming Conventions, Str & Arr Helpers, Conventions & Style, Follow Laravel Naming Conventions, No Inline JS/CSS in Blade, No Unnecessary Comments, Prefer Shorter Readable Syntax (+1 more)

### Community 107 - "SKILL (10)"
Cohesion: 0.20
Nodes (9): Common Methods, Common Pitfalls, Documentation, Generate Routes, Import Patterns, Quick Reference, Verification, Wayfinder Development (+1 more)

### Community 110 - "SEO & Home Controllers (4)"
Cohesion: 0.33
Nodes (4): HomeController, SeoController, Controller, Illuminate\Http\Response

### Community 112 - "SetLocale"
Cohesion: 0.20
Nodes (8): Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Spatie\Permission\Middleware\PermissionMiddleware, Spatie\Permission\Middleware\RoleMiddleware, Spatie\Permission\Middleware\RoleOrPermissionMiddleware, Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException

### Community 113 - "advanced queries"
Cohesion: 0.20
Nodes (9): Advanced Query Patterns, Create Dynamic Relationships via Subquery FK, Prefer `whereIn` + Subquery Over `whereHas`, Sometimes Two Simple Queries Beat One Complex Query, Use `addSelect()` Subqueries for Single Values from Has-Many, Use Compound Indexes Matching `orderBy` Column Order, Use Conditional Aggregates Instead of Multiple Count Queries, Use Correlated Subqueries for Has-Many Ordering (+1 more)

### Community 114 - "queue jobs (3)"
Cohesion: 0.20
Nodes (9): Always Implement `failed()`, Batch Related Jobs, Implement `ShouldBeUnique`, Queue & Job Best Practices, `retryUntil()` Needs `$tries = 0`, Set `retry_after` Greater Than `timeout`, Use Exponential Backoff, Use Horizon for Complex Queue Scenarios (+1 more)

### Community 117 - "EventServiceProvider"
Cohesion: 0.20
Nodes (4): Illuminate\Foundation\Support\Providers\EventServiceProvider, EventServiceProvider, EventServiceProvider, EventServiceProvider

### Community 118 - "StoreTenantRequest (2)"
Cohesion: 0.22
Nodes (6): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, supportStaff(), supportTechnician(), supportTenantUser(), TestCase

### Community 120 - "config"
Cohesion: 0.22
Nodes (8): App::environment() Checks, Configuration Rules, Encrypted Env or External Secrets, env() Only in Config Files, Configuration Best Practices, Use `App::environment()` for Environment Checks, Use Constants and Language Files, Use Encrypted Env or External Secrets

### Community 121 - "config (2)"
Cohesion: 0.22
Nodes (8): App::environment Checks, Config Rules, Encrypted Env / External Secrets, env() Only in Config Files, Configuration Best Practices, Use `App::environment()` for Environment Checks, Use Constants and Language Files, Use Encrypted Env or External Secrets

### Community 122 - "caching"
Cohesion: 0.22
Nodes (8): Caching Best Practices, Configure Failover Cache Stores in Production, Use `Cache::add()` for Atomic Conditional Writes, Use `Cache::flexible()` for Stale-While-Revalidate, Use `Cache::memo()` to Avoid Redundant Hits Within a Request, Use `Cache::remember()` Instead of Manual Get/Put, Use Cache Tags to Invalidate Related Groups, Use `once()` for Per-Request Memoization

### Community 123 - "caching (2)"
Cohesion: 0.22
Nodes (8): Caching Best Practices, Configure Failover Cache Stores in Production, Use `Cache::add()` for Atomic Conditional Writes, Use `Cache::flexible()` for Stale-While-Revalidate, Use `Cache::memo()` to Avoid Redundant Hits Within a Request, Use `Cache::remember()` Instead of Manual Get/Put, Use Cache Tags to Invalidate Related Groups, Use `once()` for Per-Request Memoization

### Community 124 - "eloquent (2)"
Cohesion: 0.22
Nodes (8): Apply Global Scopes Sparingly, Avoid Hardcoded Table Names in Queries, Cast Date Columns Properly, Define Attribute Casts, Eloquent Best Practices, Use Correct Relationship Types, Use Local Scopes for Reusable Queries, Use `whereBelongsTo()` for Relationship Queries

### Community 125 - "2019 09 15 000010 create tenants table"
Cohesion: 0.28
Nodes (3): CreateTenantsTable, CreateDomainsTable, Illuminate\Database\Migrations\Migration

### Community 126 - "Frontend Dev Dependencies (3)"
Cohesion: 0.22
Nodes (9): scripts, build, build:client, dev, format, format:check, lint, lint:check (+1 more)

### Community 127 - "TimeField"
Cohesion: 0.25
Nodes (7): attrs, isMounted, groupedSlots, model, pad(), time, blackoutRange()

### Community 128 - "caching (3)"
Cohesion: 0.29
Nodes (7): Atomic Locks for Race Conditions, Cache::add() Atomic Writes, Cache::flexible() Stale-While-Revalidate, Cache::memo(), Cache Tags, Caching Rules, once() Per-Request Memoization

### Community 129 - "Agent Guidelines (AGENTS.md) (2)"
Cohesion: 0.25
Nodes (8): Application Structure & Architecture, Conventions, Documentation Files, Foundational Context, Frontend Bundling, Laravel Boost Guidelines, Replies, Verification Scripts

### Community 130 - "blade views (2)"
Cohesion: 0.25
Nodes (7): Blade & Views Best Practices, Prefer Blade Components Over `@include`, Use `$attributes->merge()` in Component Templates, Use `@aware` for Deeply Nested Component Props, Use Blade Fragments for Partial Re-Renders (htmx/Turbo), Use `@pushOnce` for Per-Component Scripts, Use View Composers for Shared View Data

### Community 131 - "scheduling"
Cohesion: 0.25
Nodes (7): Task Scheduling Best Practices, Use `environments()` to Restrict Tasks, Use `onOneServer()` on Multi-Server Deployments, Use `runInBackground()` for Concurrent Long Tasks, Use Schedule Groups for Shared Configuration, Use `takeUntilTimeout()` for Time-Bounded Processing, Use `withoutOverlapping()` on Variable-Duration Tasks

### Community 132 - "testing"
Cohesion: 0.25
Nodes (7): Call `Event::fake()` After Factory Setup, Testing Best Practices, Use `Exceptions::fake()` to Assert Exception Reporting, Use Factory States and Sequences, Use `LazilyRefreshDatabase` Over `RefreshDatabase`, Use Model Assertions Over Raw Database Assertions, Use `recycle()` to Share Relationship Instances Across Factories

### Community 133 - "StoreModuleRequest (2)"
Cohesion: 0.25
Nodes (3): Action, StoreModuleRequest, UpdateModuleRequest

### Community 135 - "blade views (3)"
Cohesion: 0.25
Nodes (7): Blade & Views Best Practices, Prefer Blade Components Over `@include`, Use `$attributes->merge()` in Component Templates, Use `@aware` for Deeply Nested Component Props, Use Blade Fragments for Partial Re-Renders (htmx/Turbo), Use `@pushOnce` for Per-Component Scripts, Use View Composers for Shared View Data

### Community 136 - "scheduling (2)"
Cohesion: 0.25
Nodes (7): Task Scheduling Best Practices, Use `environments()` to Restrict Tasks, Use `onOneServer()` on Multi-Server Deployments, Use `runInBackground()` for Concurrent Long Tasks, Use Schedule Groups for Shared Configuration, Use `takeUntilTimeout()` for Time-Bounded Processing, Use `withoutOverlapping()` on Variable-Duration Tasks

### Community 137 - "testing (2)"
Cohesion: 0.25
Nodes (7): Call `Event::fake()` After Factory Setup, Testing Best Practices, Use `Exceptions::fake()` to Assert Exception Reporting, Use Factory States and Sequences, Use `LazilyRefreshDatabase` Over `RefreshDatabase`, Use Model Assertions Over Raw Database Assertions, Use `recycle()` to Share Relationship Instances Across Factories

### Community 138 - "composer (8)"
Cohesion: 0.25
Nodes (8): pestphp/pest-plugin, php-http/discovery, wikimedia/composer-merge-plugin, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 139 - "composer (9)"
Cohesion: 0.25
Nodes (8): ci:check, dev, Composer\\Config::disableProcessTimeout, npm run format:check, npm run lint:check, npm run types:check, npx concurrently -c \"#93c5fd,#c4b5fd,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1\" \"npm run dev\" --names='server,queue,vite, @test

### Community 140 - "composer (10)"
Cohesion: 0.25
Nodes (8): post-root-package-install, setup, composer install, npm install, npm run build, @php artisan key:generate, @php artisan migrate --force, @php -r \"file_exists('.env') || copy('.env.example', '.env');\

### Community 141 - "CentralServiceProvider"
Cohesion: 0.39
Nodes (5): Illuminate\Console\Scheduling\Schedule, CentralServiceProvider, GeneralServiceProvider, SupportServiceProvider, Nwidart\Modules\Support\ModuleServiceProvider

### Community 142 - "caching (4)"
Cohesion: 0.33
Nodes (7): Cache::flexible Stale-While-Revalidate, Cache::memo, Cache::remember, Cache Tags, Caching Rules, Failover Cache Stores, once() Per-Request Memoization

### Community 143 - "collections"
Cohesion: 0.29
Nodes (6): Choose `cursor()` vs. `lazy()` Correctly, Collection Best Practices, Use `#[CollectedBy]` for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use `lazyById()` When Updating Records While Iterating, Use `toQuery()` for Bulk Operations on Collections

### Community 144 - "mail"
Cohesion: 0.29
Nodes (6): Implement `ShouldQueue` on the Mailable Class, Mail Best Practices, Separate Content Tests from Sending Tests, Use `afterCommit()` on Mailables Inside Transactions, Use `assertQueued()` Not `assertSent()` for Queued Mailables, Use Markdown Mailables for Transactional Emails

### Community 145 - "collections (2)"
Cohesion: 0.29
Nodes (6): Choose `cursor()` vs. `lazy()` Correctly, Collection Best Practices, Use `#[CollectedBy]` for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use `lazyById()` When Updating Records While Iterating, Use `toQuery()` for Bulk Operations on Collections

### Community 146 - "http client (2)"
Cohesion: 0.29
Nodes (6): Always Set Explicit Timeouts, Fake HTTP Calls in Tests, Handle Errors Explicitly, HTTP Client Best Practices, Use Request Pooling for Concurrent Requests, Use Retry with Backoff for External APIs

### Community 147 - "mail (2)"
Cohesion: 0.29
Nodes (6): Implement `ShouldQueue` on the Mailable Class, Mail Best Practices, Separate Content Tests from Sending Tests, Use `afterCommit()` on Mailables Inside Transactions, Use `assertQueued()` Not `assertSent()` for Queued Mailables, Use Markdown Mailables for Transactional Emails

### Community 149 - "HTTP Controllers & Config (4)"
Cohesion: 0.43
Nodes (3): Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider, Laravel\Fortify\Events\RecoveryCodeReplaced, TwoFactorChallengeController

### Community 151 - "App Shell Navigation (2)"
Cohesion: 0.33
Nodes (4): { locale, locales, updateLocale }, names, { t }, useLocale()

### Community 152 - "useSidebar"
Cohesion: 0.33
Nodes (5): isCollapsed, isRestored, readStoredValue(), useSidebar(), restore()

### Community 153 - "SKILL (11)"
Cohesion: 0.33
Nodes (6): <Form> Component, @/actions and @/routes Imports, Wayfinder Development Skill, php artisan wayfinder:generate, Wayfinder + Inertia <Form>, wayfinder() Vite Plugin

### Community 154 - "SKILL (12)"
Cohesion: 0.33
Nodes (6): search-docs tool, CSS-First Configuration (@theme), Dark Mode Variants, Gap-based Spacing, Replaced v4 Utilities, Tailwind CSS Development Skill

### Community 155 - "SKILL (13)"
Cohesion: 0.33
Nodes (6): CSS-First Configuration (@theme), Dark Mode Variants, Tailwind CSS Development Skill, Gap-Based Spacing, @import "tailwindcss", Replaced v3 Utilities

### Community 156 - "plans modules permissions (2)"
Cohesion: 0.33
Nodes (6): Commercial Catalog (Plan, Module, Feature, LimitType), CatalogSeeder, Central Catalog (plans, plan_prices, modules, features, limit_types, module_permissions), Enums vs dynamic catalog, module_permissions blueprint catalog, Permission generation via Action/SpecialPermission enums + {Module}Permissions

### Community 157 - "composer (11)"
Cohesion: 0.33
Nodes (6): extra, laravel, merge-plugin, dont-discover, include, Modules/*/composer.json

### Community 159 - "package (4)"
Cohesion: 0.33
Nodes (5): private, scripts, build, dev, type

### Community 160 - "favicon"
Cohesion: 0.40
Nodes (6): favicon.svg (App Favicon), Amber Accent Dot (#F5A524), Brand Palette (navy #121A42, white, blue #5B9BF2, amber #F5A524), White Open Hexagon Outline, App Brand Mark (hexagon N with accent dot), Blue N Glyph (#5B9BF2)

### Community 161 - "SKILL (14)"
Cohesion: 0.40
Nodes (5): Basic Link Component, Client-Side Navigation, Link with Method, Prefetching, Programmatic Navigation

### Community 162 - "SKILL (15)"
Cohesion: 0.40
Nodes (5): Basic Test Structure, Basic Usage, Creating Tests, Running Tests, Test Organization

### Community 163 - "PlanLimitPivot"
Cohesion: 0.60
Nodes (3): PlanLimitPivot, SubscriptionLimitPivot, Illuminate\Database\Eloquent\Relations\Pivot

### Community 164 - "composer (12)"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 165 - "composer (13)"
Cohesion: 0.40
Nodes (5): test, @lint:check, @php artisan config:clear --ansi, @php artisan test, @types:check

### Community 166 - "logging"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 170 - "Index (2)"
Cohesion: 0.40
Nodes (5): createTechnician(), hoursChanged, saveTechnician(), toHoursModel(), toShifts()

### Community 171 - "2026 09 26 214346 use morph aliases for "
Cohesion: 0.83
Nodes (3): down(), rename(), up()

### Community 172 - "2026 09 26 214346 use morph aliases for  (2)"
Cohesion: 0.83
Nodes (3): down(), rename(), up()

### Community 173 - "console"
Cohesion: 0.50
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 180 - "Index (3)"
Cohesion: 0.50
Nodes (4): format(), goToWeek(), onWeekPicked(), submitBlackout()

### Community 181 - "Index (4)"
Cohesion: 0.50
Nodes (4): addDays(), days, formatDay(), weekTitle

## Knowledge Gaps
- **892 isolated node(s):** `BadgeTone`, `BadgeTone`, `FeatureRow`, `LimitTypeRow`, `ModuleRow` (+887 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1519 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **30 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `SupportTicket` connect `Support Appointments` to `Support Appointments (2)`, `SupportTicketPresenter`, `Polymorphic Attachments`, `RoleController`, `Support Availability Settings`, `AppointmentCancelled`, `SupportLinks`, `Attachments & Images (2)`, `Modules & Permissions Catalog`, `Tenant & User Models (2)`, `Tenant & User Models`, `HTTP Controllers & Config (2)`, `Polymorphic Attachments (3)`, `Ticket Billing Enums`, `Tenant & User Models (2)`, `Tenant & User Models (2) (2)`, `TenancyServiceProvider`, `Ticket Status & Events`?**
  _High betweenness centrality (0.032) - this node is a cross-community bridge._
- **Why does `Tenant` connect `Tenant & User Models (2)` to `RoleController`, `Support Appointments`, `Subscription Enums`, `Tenant & User Models`, `HTTP Controllers & Config (2)`, `Scheduled Subscription Changes`, `Ticket Billing Enums`, `HTTP Controllers & Config`, `Tenant & User Models (2)`, `Tenant & User Models (2) (2)`, `Scheduled Subscription Changes (2)`, `Ticket Status & Events`, `Polymorphic Attachments`, `Central Users & Auth`, `Central Form Requests (2)`, `CacheTenancyBootstrapper`, `SyncTenantPermissions`, `StoreTenantRequest`, `EnsureTenantIsActive`, `Module Activation Events`, `StoreTenantRequest (2)`?**
  _High betweenness centrality (0.023) - this node is a cross-community bridge._
- **Why does `User` connect `Tenant & User Models` to `RoleController`, `Support Appointments`, `Attachments & Images (2)`, `Tenant & User Models (2)`, `HTTP Controllers & Config (2)`, `Polymorphic Attachments (3)`, `Scheduled Subscription Changes`, `Ticket Billing Enums`, `HTTP Controllers & Config`, `Tenant & User Models (2)`, `HTTP Controllers & Config (4)`, `LoginRequest`, `TenancyServiceProvider`, `HTTP Controllers & Config (2)`, `Central Users & Auth`, `Central Form Requests (2)`, `2026 09 26 214346 use morph aliases for  (2)`, `StoreTenantRequest`, `Imageable`, `Imageable (2)`, `StoreTenantRequest (2)`?**
  _High betweenness centrality (0.018) - this node is a cross-community bridge._
- **What connects `BadgeTone`, `BadgeTone`, `FeatureRow` to the rest of the system?**
  _892 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `UI Badges, Pagination & KPIs` be split into smaller, more focused modules?**
  _Cohesion score 0.05263157894736842 - nodes in this community are weakly interconnected._
- **Should `RoleController` be split into smaller, more focused modules?**
  _Cohesion score 0.0676056338028169 - nodes in this community are weakly interconnected._
- **Should `Requester Ticket & Slot Picker` be split into smaller, more focused modules?**
  _Cohesion score 0.0505175983436853 - nodes in this community are weakly interconnected._
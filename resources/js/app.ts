import { createInertiaApp } from '@inertiajs/vue3';
import { saasAppOptions } from '@saas-core/app';

// Project pages in ./pages override the SaaS core's pages of the same name.
createInertiaApp(saasAppOptions(import.meta.glob('./pages/**/*.vue')));

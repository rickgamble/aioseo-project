# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

An AIOSEO-style WordPress SEO plugin: **PHP backend** (Composer PSR-4 autoloaded, wired through WordPress hooks/REST) + **Vue 3 admin apps** (built with Vite). This is a working scaffold — subsystems are real and consistent, but intentionally minimal (one settings screen, one REST resource, meta-description output). Extend the existing patterns rather than adding parallel ones.

## Commands

The toolchain (PHP, Composer, Node, npm) is **not installed in this environment** — these are the intended workflows; install the toolchain to run them.

```bash
composer install            # PHP deps + generates vendor/autoload.php (plugin no-ops without it)
npm install                 # JS deps

npm run dev                 # Vite build in watch mode (dev)
npm run build               # Vite production build → dist/

composer run lint           # PHPCS (WordPress Coding Standards) — config: phpcs.xml.dist
composer run lint:fix       # PHPCBF autofix
npm run lint                # ESLint over src/vue

composer run test           # PHPUnit — config: phpunit.xml.dist
vendor/bin/phpunit --filter OptionsTest    # single PHP test
npm run test                # Vitest (JS/Vue unit tests in tests/js/)
```

**PHPUnit requires the WordPress test suite.** `tests/phpunit/bootstrap.php` expects `WP_TESTS_DIR` (or `WP_PHPUNIT__DIR`) to point at a wordpress-develop `tests/phpunit/` checkout; without it the suite aborts.

## Architecture

**Boot sequence:** `aioseo-project.php` defines the `AIOSEO_PROJECT_*` constants, requires the Composer autoloader (shows an admin notice and bails if absent), registers activation/deactivation hooks, and calls `aioseo_project()` on `plugins_loaded`.

**Service container:** `aioseo_project()` (global helper in the main file) returns the `AIOSEOProject\Common\Main` singleton. `Main::load()` lazy-wires the subsystems as public properties in dependency order — **options first**, since everything reads it:
- `->options` — `Common\Options\Options`
- `->api` — `Api\Api` (always)
- `->frontend` — `Frontend\Frontend` (always; self-disables in admin)
- `->admin` — `Admin\Admin` (**only when `is_admin()`** — null on the front end)

Access subsystems through the container (`aioseo_project()->options`), never by instantiating them directly.

**Options layer** (`Common\Options\Options`): all settings live in a *single* `wp_options` row (`aioseo_project_options`) as one array, read through `get()/all()` and written through `set()/replace()`. Defaults live in `defaults()` and are merged over stored values with an in-request cache. **Add every new setting to `defaults()`** and go through this wrapper — never call `get_option()`/`update_option()` directly for plugin settings.

**REST ↔ Vue contract:** the admin Vue app talks to PHP over REST under namespace `aioseo-project/v1` (`Api\Api::NAMESPACE`), guarded by `manage_options`. The frontend store (`src/vue/settings/store.js`) hard-codes the matching route paths. **These two sides must change together** — editing a route means editing both `src/Api/Api.php` and the store.

**Admin → Vue bootstrap:** `Admin\Admin` registers the top-level menu, renders a bare mount node (`#aioseo-project-app`), and enqueues `dist/settings.js`/`.css` *only on its own screen*. It passes `restUrl` + `nonce` to the app via `wp_localize_script` as `window.aioseoProject`, which the Pinia store reads on load.

**Front-end SEO output** (`Frontend\Frontend`): runs on public requests only (returns early in admin), hooks `wp_head` to print meta tags from options. This is the extension point for schema (JSON-LD) and sitemaps — kept entirely separate from the admin Vue apps.

**Migrations** (`Common\Migration\Install`): activation calls `maybe_migrate()`, which compares the stored `aioseo_project_db_version` option against `AIOSEO_PROJECT_VERSION` and runs version-gated upgrade steps. Add new steps as `version_compare` blocks there and bump the plugin version. `uninstall.php` deletes both options on plugin deletion.

## Frontend structure

Each admin screen is its own Vite entry (registered in `vite.config.js` `entries`) with its own Vue app + Pinia store, under `src/vue/<screen>/` (`main.js` mounts, `App.vue` renders, `store.js` holds state + REST calls). `@` aliases to `src/vue`. To add a screen: add a Vite entry, create the folder, and register a menu page + asset enqueue in `Admin\Admin`.

## Conventions

- **PHP:** WordPress Coding Standards (see `phpcs.xml.dist`). PSR-4 class file naming (WP's `class-*.php` rule is disabled). Namespace prefix `AIOSEOProject`, function/constant prefixes `aioseo_project` / `AIOSEO_PROJECT`. Escape all output, sanitize all input, verify nonces/capabilities on REST routes.
- **i18n:** text domain `aioseo-project` on every user-facing string.
- **Every PHP class file guards against direct access** with `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
- **JS/Vue:** ESLint `vue3-recommended` (`.eslintrc.cjs`); tabs, single quotes, no semicolons (match existing files).

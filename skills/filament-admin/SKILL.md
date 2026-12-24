---
name: filament-admin
description: Build and maintain Mola's Filament 5 admin panel on Laravel 13 and Livewire 4. Use for panel configuration, admin resources, and multilingual UI or record editing, including Arabic RTL.
---

# Filament Admin

- Start with [`AdminPanelProvider`](../../app/Providers/Filament/AdminPanelProvider.php) and the closest existing resource. Use the installed Filament version's generators and component APIs. Keep panel code under `app/Filament` and domain rules in the application's models, policies, and services. Verify APIs in `vendor/filament` or the [Filament 5 docs](https://filamentphp.com/docs/5.x).
- The panel uses `App\Models\Admin` and the `admin` guard. Define Shield roles and permissions for that guard. Use Laravel policies for resource operations and authorize custom actions on the server. Preserve the super-admin protections in `AdminPolicy` and `RolePolicy` when changing account or role management.

## Resource layouts

- Keep forms and infolists in `Schemas` and table definitions in `Tables` within each resource directory. Delegate `form()`, `infolist()`, and `table()` to the corresponding class's `configure()` method.
- Group related fields and read-only entries in Filament `Section` components with localized headings. Use matching headings and field order for shared information in create, edit, and view pages. Follow the [admin form](../../app/Filament/Resources/Admins/Schemas/AdminForm.php) and [admin infolist](../../app/Filament/Resources/Admins/Schemas/AdminInfolist.php) for full-width sections with two-column content.
- For administrators, put the account fields and single **Roles** selector in **Admin Information**. Show that selector on create and edit, including for the super admin. Keep the reserved role selected through server-side validation. Put password entry in the create-only **Security** section and use the authorized password action for existing accounts. In the infolist, show account information and authenticator status as read-only entries.

## Panel language

- Define sidebar groups as cases in [`AdminNavigationGroup`](../../app/Enums/AdminNavigationGroup.php), with localized labels from `HasLabel::getLabel()`. Assign cases directly to resources, pages, and plugins. Filament resolves their labels in the current locale and orders groups by case order.
- Put application-owned UI copy in Laravel JSON translation files under `lang/<locale>.json`. Use the English source text as the key in `__()` and provide values for every configured panel language. When renaming a resource, review both the singular and plural labels so navigation, list headings, and create actions use consistent terminology. Include navigation groups, actions, notifications, filters, validation attributes, and export headers where present. Reuse Filament's built-in strings and override only the keys that need a project-specific translation.
- When adding language selection, use one supported-locale list and a deterministic fallback. Validate selections against the list and persist the chosen locale in the session, or in the admin's preference when account-level persistence is required. Set the locale after the session starts and before rendering. Register the locale middleware as persistent in the panel so Livewire updates resolve strings in the same language. Use a full page refresh after switching so the document language and direction update. See [panel configuration](https://filamentphp.com/docs/5.x/panel-configuration).
- Use Filament's direction handling and logical spacing and alignment in custom Blade and CSS. Format display dates and numbers in the active locale while preserving the underlying stored values and stable identifiers.

## Translated records

- Store localized content in per-attribute JSON columns with Spatie `HasTranslations`. Use `alareqi/filament-translatable-fields` for the corresponding Filament fields, following the column inventory and locale conventions in the [Figma data model](../../docs/figma-data-model.md).
- On forms and infolists, apply layout methods such as `columnSpanFull()` after `translatable()` so the layout applies to the wrapper returned by the plugin. Give long titles, summaries, and body text the full width of their section. Keep related short fields in a responsive grid that stacks on narrow screens.
- Choose the record's editing locale independently of the panel language. Define required languages and display fallback explicitly. Preserve other translations on partial edits and never save fallback text into a missing translation implicitly.
- If a feature searches, sorts, filters, or exports translated values, define the locale and fallback for those operations explicitly. Use a database query against the chosen representation for search, sorting, and filtering so pagination matches the displayed results.

## Uploads and sample content

- Laravel and Filament share `FILESYSTEM_DISK=uploads`. The disk uses `storage/app/uploads` and is exposed at `/uploads` via `php artisan storage:link`. Store disk-relative paths such as `image_path` on the owning record. Use the same disk for the form, table, infolist, and seeder. Set an explicit private disk for protected attachments.
- For Figma sample images, use the original rectangular artwork, keep crop and rotation in the frontend, and use WebP for photographic assets. Bundle seed images locally and write seeders so reruns preserve records edited in the admin panel.
- When the user confirms a migration has only run locally, fold requested schema revisions into the original migration and reconcile the local migration history while preserving existing data.

## Verification

- When changing a resource form or infolist, open the relevant create, edit, and view pages. Check section headings, operation-specific fields, and saved selections through the normal resource actions.
- Exercise the changed page or resource in each configured language, including an RTL language when available. For locale switching, verify the document direction, a subsequent Livewire request, and language persistence through navigation and validation errors.
- Check translated field widths and the locale switcher in the browser at both desktop and narrow widths. Verify that links and paths read left-to-right in RTL forms and infolists.
- For translated records, verify that editing one language preserves the others and that missing translations follow the intended fallback. Check resource permissions with users who should have and should lack access when authorization changes.

---
name: filament-admin
description: Build and maintain Mola's Filament 5 admin panel on Laravel 13 and Livewire 4. Use for panel configuration, admin resources, and multilingual UI or record editing, including Arabic RTL.
---

# Filament Admin

- Start with [`AdminPanelProvider`](../../app/Providers/Filament/AdminPanelProvider.php) and the closest existing resource. Use the installed Filament version's generators and component APIs. Keep panel code under `app/Filament` and domain rules in the application's models, policies, and services. Verify APIs in `vendor/filament` or the [Filament 5 docs](https://filamentphp.com/docs/5.x).
- Keep resource forms and infolists in `Schemas` and table definitions in `Tables` within each resource directory. Delegate to each class's `configure()` method from the resource.
- The panel uses `App\Models\Admin` and the `admin` guard. Define Shield roles and permissions for that guard. Use Laravel policies for resource operations and authorize custom actions on the server. Preserve the super-admin protections in `AdminPolicy` and `RolePolicy` when changing account or role management.

## Panel language

- Put application-owned UI copy in Laravel JSON translation files under `lang/<locale>.json`. Use the English source text as the key in `__()` and provide values for every configured panel language. Set explicit translated singular and plural resource labels when the inferred names are unsuitable. Include navigation groups, actions, notifications, filters, validation attributes, and export headers where present. Reuse Filament's built-in strings and override only the keys that need a project-specific translation.
- When adding language selection, use one supported-locale list and a deterministic fallback. Validate selections against the list and persist the chosen locale in the session, or in the admin's preference when account-level persistence is required. Set the locale after the session starts and before rendering. Register the locale middleware as persistent in the panel so Livewire updates resolve strings in the same language. Use a full page refresh after switching so the document language and direction update. See [panel configuration](https://filamentphp.com/docs/5.x/panel-configuration).
- Use Filament's direction handling and logical spacing and alignment in custom Blade and CSS. Format display dates and numbers in the active locale while preserving the underlying stored values and stable identifiers.

## Translated records

- Choose the record's editing locale independently of the panel language. Reuse an existing translation model or package if the project adopts one. Define required languages and display fallback explicitly. Preserve other translations on partial edits and never save fallback text into a missing translation implicitly.
- If a feature searches, sorts, filters, or exports translated values, define the locale and fallback for those operations explicitly. Use a database query against the chosen representation for search, sorting, and filtering so pagination matches the displayed results.

## Verification

- Exercise the changed page or resource in each configured language, including an RTL language when available. For locale switching, verify the document direction, a subsequent Livewire request, and language persistence through navigation and validation errors.
- For translated records, verify that editing one language preserves the others and that missing translations follow the intended fallback. Check resource permissions with users who should have and should lack access when authorization changes.

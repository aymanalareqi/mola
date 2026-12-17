---
name: frontend
description: Build and maintain Mola's public website with Laravel Blade, Livewire 4, and Tailwind CSS 4. Use for the shared layout, Figma screens, public navigation, and Arabic or English page behavior.
---

# Mola Frontend

- Start with [the shared layout](../../resources/views/components/site/layout.blade.php), [public routes](../../routes/web.php), and [Tailwind CSS](../../resources/css/app.css). Read the relevant Figma frame before implementing a screen and reuse the existing brand assets under `public/images/mola`.
- Keep shared markup in Blade components. Use full-page Livewire components for interactive pages and keep local display state in native HTML or Livewire's bundled Alpine where appropriate. Validate action inputs on the server and keep database queries and URL validation in PHP.
- Use the existing Vite entrypoints and Tailwind 4 `@theme` tokens for shared colors and fonts. Prefer mobile-first utilities and logical spacing. Keep Tailwind class names static so the build can discover them.
- Use `mcamara/laravel-localization` with Arabic RTL at `/` and English LTR under `/en`. Add locales in [the localization config](../../config/laravellocalization.php) and keep public routes cacheable. Apply the [public locale middleware](../../app/Http/Middleware/SetPublicLocale.php) so Livewire updates inherit their original route language. Use full navigation for language changes so the document direction updates.
- Keep public copy in [`lang/website/ar.json`](../../lang/website/ar.json) and [`lang/website/en.json`](../../lang/website/en.json) with `website.*` keys. Admin copy lives in the root locale JSON files.
- Read editorial content from the corresponding models in the [Figma data model](../../docs/figma-data-model.md). Render only records eligible for publication. Generate image URLs from disk-relative paths using the configured filesystem. Keep source photos rectangular and apply any Figma crop or rotation in CSS.
- Use named routes for available pages. Render links and controls when their destinations or behavior exist. Keep interactive controls keyboard accessible, with translated accessible labels, visible focus styles, and appropriate empty states.
- Verify changes with `npm run build` and the relevant Laravel or Livewire tests. Check the rendered page in both directions at desktop and mobile widths when changing layout or navigation.

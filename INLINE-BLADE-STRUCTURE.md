# SHAHBAZ — CSS and JavaScript inside Blade files

This package replaces the project's `resources/` and `public/` folders and adds
`config/view.php` plus `storage/framework/views/.gitignore` for Laravel's view
compiler. It does not replace `app/`, `routes/`, `database/`, `vendor/`, `.env`,
`.git/`, or the existing database.

## Ownership rules

- `layouts/storefront.blade.php`: only site-wide design tokens, reset/foundation,
  generic layout/control styles and genuinely global responsive/motion rules.
- Every page has its own CSS in `@section('page-styles')` in that page's Blade file.
- Page JavaScript is in an inline `<script>` pushed from that same page's Blade file.
- `partials/header.blade.php`: header, mobile menu, drawer/live-search CSS and JS.
- `partials/footer.blade.php`: footer CSS and markup.
- `partials/mobile-navigation.blade.php`: bottom mobile navigation CSS and markup.
- `partials/product-card.blade.php`: reusable product card CSS and markup.
- `vendor/pagination/shahbaz.blade.php`: the shared pagination CSS and markup used by
  both category and search pages.
- `components/icon.blade.php`: SVG icon rendering; no external stylesheet or script.

## Page files

- `storefront/home.blade.php`: home hero, carousel, category tiles, brand story,
  limited products and carousel JavaScript.
- `storefront/category.blade.php`: category page, filters and filter JavaScript.
- `storefront/product.blade.php`: product detail, variants, size guide and product JS.
- `storefront/cart.blade.php`: cart rows, quantity form, removal controls and summary.
- `storefront/wishlist.blade.php`: wishlist page.
- `storefront/search.blade.php`: search results.
- `account/index.blade.php`: account page.
- `auth/login.blade.php` and `auth/register.blade.php`: authentication pages.

The four catalog categories continue to share `category.blade.php`; this avoids
four duplicated page implementations while keeping their data-driven content.

## CSS cascade

CSS is grouped with native CSS cascade layers: `base`, `components`, then `pages`.
This keeps page-specific rules above reusable component rules without requiring
separate stylesheets or `!important` overrides. Style tags for shared components
are kept directly in the Blade partial that owns those components.

## Public folder

`public/assets/images/` retains the project's images. Standalone project CSS and
JavaScript files are intentionally absent. `public/index.php`, `.htaccess`,
`robots.txt`, and `favicon.ico` remain present. No Vite manifest is required.

## Installation

1. Keep the existing Laravel project root and its `.git/`, `.env`, `app/`,
   `routes/`, `database/`, and `vendor/` intact.
2. Extract this archive directly into the Laravel project root, replacing the
   old `resources/` and `public/` folders. Copy the included `config/view.php`,
   `storage/framework/views/.gitignore`, `package.json`, and `vite.config.js` to
   their matching root paths.
3. Run `php artisan optimize:clear` and `php artisan serve`.

No `npm run build` is needed. The `npm run build` entry is an informational no-op
so that an old habit of invoking it does not fail due to the removal of Vite.

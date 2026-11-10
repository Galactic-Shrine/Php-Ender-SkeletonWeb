# Ender Web Skeleton (Odyssey TE by default)

A template for future publication as `ender/skeleton-web`. When the Ender packages become available on Packagist, install dependencies with `composer install` and serve `public/` as the document root. Until publication, use the monorepo's `examples/webapp` or path repositories. Do not expose `.env`, vendor or templates under the web root.

## Alpha.8 demo

The starter now includes reusable layouts/components, translated FR/EN interface labels, and a CSS asset in `public/assets/css/ender.css`. Navigate to `/?lang=fr` or `/?lang=en`. The web server document root must be `public/`.

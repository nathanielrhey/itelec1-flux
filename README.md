# itelec1-flux

**Group Name:** flux

## Members
- Maglinte, Nathaniel Rhey - Project Lead
- Ramirez, Christian Joseph - QA 
- Lastimos, Narzues Anthony - Backend / Database 
- Rodrigo, Coolbay John - Frontend
- Laurente, Ivan Chris - Documentation

## Project Setup (`fluxPetShop`)
1. Open the Laravel app folder:
   ```bash
   cd fluxPetShop
   ```
2. Install PHP dependencies and create your local environment file (never commit `.env` or secrets):
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Configure MySQL in `fluxPetShop/.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=flux_petshop`) and make sure MySQL is running, then run migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Start the local development server:
   ```bash
   php artisan serve
   ```

## M5 Management and API
- Before seeding, set `ADMIN_NAME`, `ADMIN_EMAIL`, and a unique `ADMIN_PASSWORD` (at least 12 characters) in `fluxPetShop/.env` to provision the private Admin account. Admin credentials are not hard-coded.
- Customer registration creates a signed-in Customer account and opens the storefront. Customers can view only their own orders; only Admin accounts can access the dashboard and all-sales history.
- Open `/admin/products` to create, edit, and delete catalog products. Products with order history cannot be deleted.
- Open `/admin/orders` to change order statuses among Pending, Ready, and Completed.
- `GET /api/catalog` returns the current products and their categories as JSON.
- Run `php artisan route:list` from `fluxPetShop` to inspect the registered admin and API routes.

## Vercel Deployment
- The Laravel app uses a FrankenPHP container on Vercel; its Vite assets are built into `public/build` inside the image. In Vercel, set the Root Directory to `fluxPetShop` and the Framework Preset to **Container**.
- Add `APP_KEY`, MySQL connection values (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), and the private Admin variables (`ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`) in Vercel Environment Variables. Generate `APP_KEY` with `php artisan key:generate --show`; use a persistent external MySQL database because Vercel containers do not retain local SQLite or session files.
- Run `php artisan migrate --force` against the configured database before using the deployed app. Never run `migrate:fresh` against production.

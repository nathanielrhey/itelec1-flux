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

## M6 Management and API
- Configure `ADMIN_NAME`, `ADMIN_EMAIL`, and a private `ADMIN_PASSWORD` of at least 12 characters in `fluxPetShop/.env`, then run `php artisan migrate` and `php artisan db:seed --class=AdminUserSeeder` from `fluxPetShop`. Use `/login` to access the Admin Dashboard; there is no public registration.
- Open `/admin/products` to create, edit, and delete catalog products. Products with order history cannot be deleted.
- Open `/admin/orders` to change order statuses among Pending, Ready, and Completed.
- `GET /api/catalog` returns the current products and their categories as JSON.
- Run `php artisan route:list` from `fluxPetShop` to inspect the registered admin and API routes.

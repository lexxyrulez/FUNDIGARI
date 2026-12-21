# Fundi Gari

Car service at the customer's home: online booking, job tracking, quotes and service history. Laravel 13, Swahili and English, works as an app on phones (PWA).

- **Booking without an account**: the customer chooses the services, a day and a time, and where the car is.
- **Tracking page** for every booking, with its own code: status, mechanic, price, and a button to cancel.
- **Customers with an account** see all their bookings and the history of their cars.
- **The workshop** (admin) confirms bookings, sends the mechanic, gives the price and marks it paid, and chooses the services, prices, open days and how many cars fit in each time.

After installing, make yourself admin with `php artisan app:admin 07XXXXXXXX`, then open **Admin → Bookings → Settings** to put the workshop's WhatsApp number and open days.

## Run it here

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=DemoSeeder   # optional examples; sign in with 0700000001 and demo1234
php artisan serve
```

Never run the DemoSeeder on the real website.

## Put it on cPanel

In the subdomain's folder:

```bash
git init -b main && git remote add origin https://github.com/lexxyrulez/FUNDIGARI.git
git fetch origin && git checkout -f -B main origin/main
php ~/composer.phar install --no-dev --optimize-autoloader
cp .env.example .env     # then fill in APP_ENV, APP_DEBUG, APP_URL and DB_*
php artisan key:generate --force
php artisan migrate --force
php artisan optimize
```

Copy the `.htaccess` of another app on the same server, register on the site, then:

```bash
php artisan app:admin 07XXXXXXXX
```

To update: `git pull && php ~/composer.phar install --no-dev -o && php artisan migrate --force && php artisan optimize`.

## Tests

`php vendor/bin/phpunit`

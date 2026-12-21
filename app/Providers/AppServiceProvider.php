<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        // @tsh($amount) prints "TSh 150,000".
        Blade::directive('tsh', fn (string $amount) => "<?php echo 'TSh '.number_format((float) ($amount)); ?>");

        Paginator::defaultSimpleView('partials.pagination');
        Paginator::defaultView('partials.pagination');
    }
}

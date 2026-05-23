<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Helper: resolve book cover URL
        // - cover dimulai "assets/" → dari public/assets (gambar lama/seeder)
        // - cover lainnya → dari storage (upload baru)
        Blade::directive('coverUrl', function ($expression) {
            return "<?php echo e(
                $expression
                    ? (str_starts_with($expression, 'assets/')
                        ? asset($expression)
                        : asset('storage/' . $expression))
                    : null
            ); ?>";
        });
    }
}

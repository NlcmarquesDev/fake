<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        //Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();
//

        view()->composer(['admin/*'], function($view){
            $returnVariables = Cache::remember('globalVariables', 60, function() use ($view){
                return [
                    'usersCount' => User::count(),
                    'postsCount' => Post::count(),
                ];
            });
            $view->with($returnVariables);
          // Cache::get('globalVariables');
        });


       /* view()->composer(['admin/*'], function($view){
            $view->with([
                'usersCount' => User::count(),
                'postsCount' => Post::count(),
            ]);
        });*/


       /* view()->share('usersCount', $usersCount);
       view()->share('postsCount', $postsCount);*/
    }
}

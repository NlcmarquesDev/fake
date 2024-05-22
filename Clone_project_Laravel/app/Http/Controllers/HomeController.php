<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       // $this->middleware("auth");
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        
      $posts =  Cache::remember('Post', 60, function() {
        return
            Post::with(['photo', 'categories'])->latest('created_at')->get();
       });

        $todaysPost = Cache::remember('today', 60, function(){
            return
                Post::orderByDesc('today_clicks')->limit(2)->get();

        });

        $postfeatured = Cache::remember('featured', 60, function() {
            return
            Post::latest('created_at')->first();
        });


        return view("home", compact('posts','postfeatured', 'todaysPost'));
    }
}

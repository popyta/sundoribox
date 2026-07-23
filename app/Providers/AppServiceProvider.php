<?php



namespace App\Providers;



use Illuminate\Support\ServiceProvider;



use Illuminate\Support\Facades\View;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // এই কোডটি নিশ্চিত করবে যে আপনার সাইটের সব পেজে ( * ) 
        // $categories ভেরিয়েবলটি সবসময় ডেটাবেস থেকে মেনুর লিস্ট নিয়ে যাবে।
        View::composer('*', function ($view) {
            $categories = Category::whereNull('parent_id')
                                    ->with('children')
                                    ->get();
            $view->with('categories', $categories);
        });
    }
}
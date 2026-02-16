<?php

namespace App\Http\Middleware;

use App\Models\Recipe;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class TrackRecipeViews
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Cek apakah ini halaman detail resep
        if ($request->route()->getName() === 'recipe.detail') {
            $recipe = $request->route('recipe'); // atau $request->route()->parameter('slug')

            if ($recipe && $recipe instanceof Recipe) {
                $this->trackView($recipe);
            }
        }

        return $response;
    }

    /**
     * Track view count untuk resep
     */
    private function trackView(Recipe $recipe): void
    {
        $cookieName = 'recipe_viewed_' . $recipe->id;

        // Cek apakah user sudah melihat resep ini dalam 24 jam terakhir
        if (!Cookie::has($cookieName)) {
            // Increment view count
            $recipe->incrementViews();

            // Set cookie selama 24 jam
            Cookie::queue($cookieName, true, 60 * 24);
        }
    }
}

<?php

// app/Http/Controllers/GoogleReviewController.php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\GoogleReview;
use Illuminate\Support\Facades\Auth;


class GoogleReviewController extends Controller
{

    public function index()
    {
        //dd("HOLA");
        $reviews = GoogleReview::where('rating', '>=', 4)
            ->orderByDesc('reviewed_at')
            ->get();
        return view('resenas.index', compact('reviews'));
    }

    public function actualizar()
    {
        //dd("HEHO");
        if (!Auth::user()?->is_admin) {
            abort(403);
        }


        $placeId = 'ChIJNzs7RIUHnhIRJ0xUq0tjqus';
        $apiKey = 'AIzaSyCxHg5e2cshGgsUuw0Ea5yK73exkgWF7E4';
        $url = "https://maps.googleapis.com/maps/api/place/details/json?place_id=$placeId&fields=reviews&language=es&key=$apiKey";

        $response = Http::get($url);
        $data = $response->json();


        $reviews = collect($data['result']['reviews'] ?? [])
            ->filter(fn($r) => $r['rating'] >= 4)
            ->sortByDesc("time")
            ->take(5)
            ->values();



        GoogleReview::truncate();

        foreach ($reviews as $review) {
            GoogleReview::create([
                'author_name' => $review['author_name'],
                'profile_photo_url' => $review['profile_photo_url'] ?? null,
                'text' => $review['text'] ?? null,
                'rating' => $review['rating'],
                'relative_time_description' => $review['relative_time_description'] ?? null,
                'reviewed_at' => \Carbon\Carbon::createFromTimestamp($review['time']),
            ]);
        }



        return redirect()->back()->with('success', '¡Reseñas actualizadas correctamente!');
    }


    // public function actualizar()
    // {
    //     // Solo admin puede ejecutar
    //     if (!Auth::user()->is_admin) {
    //         abort(403);
    //     }

    //     $placeId = 'ChIJNzs7RIUHnhIRJ0xUq0tjqus';
    //     $apiKey = 'AIzaSyCxHg5e2cshGgsUuw0Ea5yK73exkgWF7E4';
    //     $url = "https://maps.googleapis.com/maps/api/place/details/json?place_id=$placeId&fields=reviews&language=es&key=$apiKey";

    //     $response = Http::get($url);
    //     $data = $response->json();

    //     $reviews = collect($data['result']['reviews'] ?? [])
    //         ->filter(fn($r) => $r['rating'] >= 4)
    //         ->sortByDesc('rating')
    //         ->take(5)
    //         ->values();

    //     GoogleReview::truncate();

    //     foreach ($reviews as $review) {
    //         GoogleReview::create([
    //             'author_name' => $review['author_name'],
    //             'profile_photo_url' => $review['profile_photo_url'] ?? null,
    //             'text' => $review['text'] ?? null,
    //             'rating' => $review['rating'],
    //             'relative_time_description' => $review['relative_time_description'] ?? null,
    //         ]);
    //     }

    //     return redirect()->back()->with('success', '¡Reseñas actualizadas correctamente!');
    // }

}

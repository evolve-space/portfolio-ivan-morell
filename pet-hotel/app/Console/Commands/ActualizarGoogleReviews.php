<?php

// app/Console/Commands/ActualizarGoogleReviews.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\GoogleReview;
use Illuminate\Support\Facades\Artisan;


class ActualizarGoogleReviews extends Command
{
    protected $signature = 'google:actualizar-reviews';
    protected $description = 'Obtiene y guarda las últimas reseñas de Google';

    public function handle()
    {

        dd("HANDLE");




        $placeId = 'ChIJNzs7RIUHnhIRJ0xUq0tjqus';
        $apiKey = 'AIzaSyCxHg5e2cshGgsUuw0Ea5yK73exkgWF7E4';

        $url = "https://maps.googleapis.com/maps/api/place/details/json?place_id=$placeId&fields=reviews&language=es&key=$apiKey";
        $response = Http::get($url);
        if (!$response->ok()) {
            $this->error('La llamada a la API de Google ha fallado: ' . $response->status());
            dd($response->body());
        }

        $data = $response->json();
        $reviews = collect($data['result']['reviews'] ?? [])
            ->sortByDesc('time') // Sort by most recent
            ->take(5)
            ->values();
        dd($data['result']['reviews']);


        GoogleReview::truncate(); // Opcional: Borra las anteriores

        foreach ($reviews as $review) {
            GoogleReview::create([
                'author_name' => $review['author_name'],
                'profile_photo_url' => $review['profile_photo_url'] ?? null,
                'text' => $review['text'] ?? null,
                'rating' => $review['rating'],
                'relative_time_description' => $review['relative_time_description'] ?? null,
            ]);
        }
    }

    public function actualizar()
    {
        Artisan::call('google:actualizar-reviews');

        return redirect()->back()->with('success', 'Reseñas de Google actualizadas correctamente.');
    }
}

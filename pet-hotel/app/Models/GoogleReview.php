<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleReview extends Model
{
    // app/Models/GoogleReview.php

    protected $fillable = [
        'author_name',
        'profile_photo_url',
        'text',
        'rating',
        'relative_time_description',
        'reviewed_at',
    ];
}

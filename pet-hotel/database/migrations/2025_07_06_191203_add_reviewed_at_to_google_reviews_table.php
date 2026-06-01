<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReviewedAtToGoogleReviewsTable extends Migration
{
    public function up()
    {
        Schema::table('google_reviews', function (Blueprint $table) {
            $table->timestamp('reviewed_at')->nullable()->after('relative_time_description');
        });
    }

    public function down()
    {
        Schema::table('google_reviews', function (Blueprint $table) {
            $table->dropColumn('reviewed_at');
        });
    }
}

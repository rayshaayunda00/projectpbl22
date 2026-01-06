<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveIsApprovedFromReviewsTable extends Migration
{
    public function up()
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }

    public function down()
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false);
        });
    }
}
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveIsCustomFromProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_custom');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_custom')->default(false)->after('is_best_seller');
        });
    }
}
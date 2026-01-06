<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('manual_expenses', function (Blueprint $table) {
            $table->string('title')->after('id');
            $table->decimal('amount', 15, 2)->after('title');
            $table->timestamp('occurred_at')->nullable()->after('amount');
            $table->text('notes')->nullable()->after('occurred_at');
            $table->string('category')->nullable()->after('notes');
        });
    }

    public function down()
    {
        Schema::table('manual_expenses', function (Blueprint $table) {
            $table->dropColumn(['title', 'amount', 'occurred_at', 'notes', 'category']);
        });
    }
};
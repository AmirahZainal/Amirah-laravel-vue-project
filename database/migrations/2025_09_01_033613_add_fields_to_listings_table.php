<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->unsignedTinyInteger(column: 'beds');
            $table->unsignedTinyInteger(column: 'baths');
            $table->unsignedSmallInteger(column: 'area');


            $table->tinyText(column: 'city');
            $table->tinyText(column: 'code');
            $table->tinyText(column: 'street');
            $table->tinyText(column: 'street_nr');

            $table->unsignedInteger('price');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Schema::table('listings', function (Blueprint $table) {
        //    $table->dropColumn()
        //}); or cara kt bwh ni leh gak

        Schema::dropColumns('listings', [
            'beds','baths','area','city','code','street','street_nr','price'
        ]);
    }
};

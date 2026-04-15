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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('userid');
            $table->string('pw');
            $table->string('name');
            $table->string('email');
            $table->string('salt');
            $table->timestamps();
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('title');
            $table->string('date');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('photo');
            $table->string('title');
            $table->string('price');
            $table->string('discount')->nullable();
            $table->string('delivery');
            $table->timestamps();
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('userid');
            $table->string('photo');
            $table->string('title');
            $table->string('price');
            $table->string('count')->default(1);
            $table->string('calcPrice');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('products');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('users');
    }
};

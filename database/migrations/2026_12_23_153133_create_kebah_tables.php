<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('portion')->nullable();          // যেমন: 5 pcs, per 100g, 1:2
            $table->unsignedInteger('price');                // টাকায়
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);  // হোমপেজের স্লাইডারে দেখাবে
            $table->boolean('is_active')->default(true);     // বন্ধ করলে সাইটে লুকিয়ে যাবে
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('festivals', function (Blueprint $table) {
            $table->id();
            $table->string('title');                          // যেমন: Eid Mubarak
            $table->string('slug')->unique();
            $table->string('badge_text')->default('OFFER');   // কার্ডের স্টিকার: EID OFFER
            $table->text('greeting')->nullable();
            $table->longText('description')->nullable();
            $table->string('banner')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('festival_menu_item', function (Blueprint $table) {
            $table->foreignId('festival_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
            $table->unsignedInteger('discount_value')->default(0);
            $table->primary(['festival_id', 'menu_item_id']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('online_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url')->nullable();
            $table->string('color')->default('#e2231a');
            $table->boolean('is_active')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_services');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('festival_menu_item');
        Schema::dropIfExists('festivals');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('categories');
    }
};

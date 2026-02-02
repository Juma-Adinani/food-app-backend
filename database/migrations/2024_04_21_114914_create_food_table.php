<?php

use App\Models\Category;
use App\Models\Restaurant;
use App\Models\RestaurantWorker;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('food', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->foreignIdFor(RestaurantWorker::class)->constrained('restaurant_worker')->onUpdate('cascade');
            $table->foreignIdFor(Restaurant::class)->constrained('restaurant')->onUpdate('cascade');
            $table->boolean('is_available')->default(true);
            $table->foreignIdFor(Category::class)->constrained('category')->onUpdate('cascade');
            $table->string('image_format');
            $table->timestamps();
        });
        DB::statement('ALTER TABLE food ADD COLUMN image LONGBLOB NOT NULL AFTER image_format');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food');
    }
};

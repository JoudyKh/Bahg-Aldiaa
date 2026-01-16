<?php

use App\Constants\Constants;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->json('name')->nullable();
            $table->string('image')->nullable();
            $table->json('description')->nullable();
            $table->double('price')->nullable();
            $table->boolean('is_special')->default(0);
            $table->integer('quantity')->default(0);
            $table->string('qr')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};

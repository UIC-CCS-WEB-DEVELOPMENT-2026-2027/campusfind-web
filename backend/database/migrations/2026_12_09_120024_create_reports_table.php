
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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('type', 10);
            $table->string('name', 80);
            $table->string('category', 50);
            $table->string('location', 100);
            $table->dateTime('occurred_at');
            $table->text('description');
            $table->string('photo_path', 255)->nullable();
            $table->string('status', 30)->default('In review');
            $table->boolean('is_listed')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};

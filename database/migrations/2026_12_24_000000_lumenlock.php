<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username', 30)->unique()->nullable();
            $t->string('role', 10)->default('pembeli');
        });
        Schema::create('photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('seller_id')->constrained('users');
            $t->foreignId('owner_id')->nullable()->constrained('users');
            $t->string('title', 100); $t->string('category', 20); $t->unsignedInteger('price');
            $t->text('desc')->nullable(); $t->string('img')->nullable(); $t->string('grad', 60);
            $t->string('tx', 20)->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('photos'); }
};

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
            $t->string('sign_public')->nullable(); $t->text('sign_secret')->nullable();
        });
        Schema::create('photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('seller_id')->constrained('users');
            $t->foreignId('owner_id')->nullable()->constrained('users');
            $t->string('title', 100); $t->string('category', 20); $t->unsignedInteger('price');
            $t->text('desc')->nullable(); $t->string('file', 40); $t->char('sha256', 64); $t->char('phash', 64);
            $t->string('wrapped_key'); $t->string('signature'); $t->string('grad', 60);
            $t->string('tx', 20)->nullable();
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('ref', 20)->unique();
            $t->foreignId('photo_id')->constrained();
            $t->foreignId('buyer_id')->constrained('users');
            $t->unsignedInteger('amount'); $t->string('status', 10); $t->dateTime('expires_at');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); Schema::dropIfExists('photos'); }
};

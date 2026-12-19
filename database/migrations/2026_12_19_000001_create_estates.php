<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('invite')->unique();
            $table->foreignId('owner_id')->constrained('users');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('estate_id')->nullable()->constrained();
        });
        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->uuid('submission')->unique();
            $table->string('block');
            $table->integer('tph');
            $table->integer('ripe');
            $table->integer('raw');
            $table->integer('loose');
            $table->integer('kg');
            $table->string('truck');
            $table->timestamp('created_at');
            $table->index(['estate_id','created_at']);
        });
        Schema::create('duties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->constrained();
            $table->string('title');
            $table->boolean('done')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duties');
        Schema::dropIfExists('harvests');
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('estate_id'));
        Schema::dropIfExists('estates');
    }
};
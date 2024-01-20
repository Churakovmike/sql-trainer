<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 512);
            $table->string('chpu', 256);
            $table->text('description');
            $table->longText('content');
            $table->tinyInteger('status')->default(0)->index();
            $table->integer('views_count')->default(0);
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id', 'user_id_fk')->references('id')->on('users');
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign('user_id_fk');
        });
        Schema::dropIfExists('articles');
    }
};

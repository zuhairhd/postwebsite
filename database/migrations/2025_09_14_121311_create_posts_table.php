<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();                   // BIGINT auto-increment primary key
            $table->string('title');        // VARCHAR(255) title
            $table->text('body');           // TEXT body/content
            $table->timestamp('published_at')->nullable(); // optional publish time
            $table->timestamps();           // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');      // rollback: drop the table
    }
};

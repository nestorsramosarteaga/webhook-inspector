<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('endpoint_id')->constrained()->cascadeOnDelete();
            $table->string('method', 10);
            $table->text('path')->nullable();
            $table->text('query_string')->nullable();
            $table->json('headers');
            $table->longText('body')->nullable();
            $table->string('body_encoding', 10)->default('utf-8');
            $table->unsignedInteger('size');
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['endpoint_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_requests');
    }
};

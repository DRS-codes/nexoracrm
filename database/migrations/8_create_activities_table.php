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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id');
            $table->unsignedBigInteger('deal_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->enum('type', ['call','email','meeting','note','task','automation']);
            $table->string('subject');
            $table->text('description')->nullable();
            $table->enum('status', ['open','done','canceled'])->default('open');
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
             
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};

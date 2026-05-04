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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('source_id')->nullable()->constrained('lead_sources')->onDelete('set null');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('company_name');
            $table->string('email');
            $table->string('phone');
            $table->string('title');
            $table->string('website');
            $table->string('industry');
            $table->unsignedInteger('company_size');
            $table->decimal('budget', 12,2);
            $table->unsignedInteger('score')->default(0);
            $table->enum('status', ['new','contacted','qualified','disqualified'])->default('new');
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
             
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};

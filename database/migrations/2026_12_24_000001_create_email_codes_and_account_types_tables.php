<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_codes', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('code_hash');
            $table->timestamp('expires_at')->index();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
            $table->index(['email', 'consumed_at']);
        });

        Schema::create('account_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('short_description', 255)->nullable();
            $table->text('description')->nullable();
            $table->decimal('initial_deposit', 15, 2)->default(0);
            $table->decimal('monthly_fee', 15, 2)->default(0);
            $table->decimal('annual_interest_rate', 6, 3)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('account_type_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_type_id')->constrained()->cascadeOnDelete();
            $table->string('document_type', 60);
            $table->string('label', 160);
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['account_type_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_type_requirements');
        Schema::dropIfExists('account_types');
        Schema::dropIfExists('email_codes');
    }
};

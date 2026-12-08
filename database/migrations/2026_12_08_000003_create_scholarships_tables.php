<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->restrictOnDelete();
            $table->string('type', 20)->index(); // national, international
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('provider')->nullable();
            $table->string('funding_type', 30)->index(); // fully_funded, partially_funded
            $table->text('summary');
            $table->longText('benefits')->nullable();
            $table->longText('eligibility')->nullable();
            $table->string('ielts_requirement', 30)->default('required')->index(); // required, optional, waived_epc, not_required
            $table->boolean('has_application_fee')->default(false)->index();
            $table->string('application_fee_note')->nullable();
            $table->date('opens_at')->nullable();
            $table->date('deadline')->nullable()->index();
            $table->string('deadline_type', 20)->default('fixed'); // fixed, rolling, varies
            $table->string('official_url', 500);
            $table->string('status', 20)->default('draft')->index(); // draft, published, archived
            $table->timestamp('verified_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('degree_level_scholarship', function (Blueprint $table) {
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->foreignId('degree_level_id')->constrained('degree_levels')->cascadeOnDelete();
            $table->primary(['scholarship_id', 'degree_level_id']);
        });

        Schema::create('field_scholarship', function (Blueprint $table) {
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->foreignId('field_id')->constrained('fields_of_study')->cascadeOnDelete();
            $table->primary(['scholarship_id', 'field_id']);
        });

        Schema::create('scholarship_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->string('name');
            $table->text('note')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('scholarship_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_steps');
        Schema::dropIfExists('scholarship_documents');
        Schema::dropIfExists('field_scholarship');
        Schema::dropIfExists('degree_level_scholarship');
        Schema::dropIfExists('scholarships');
    }
};

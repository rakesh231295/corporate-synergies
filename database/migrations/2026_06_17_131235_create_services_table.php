<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();       // Layer 1: main content (Summernote)
            $table->longText('services_include')->nullable();  // Layer 2: sub-services list (Summernote)
            $table->longText('benefits')->nullable();          // Layer 3: benefits (Summernote)
            $table->longText('who_can_benefit')->nullable();
            $table->longText('why_choose_us')->nullable();
            $table->longText('faq')->nullable();               // JSON array of Q&A
            $table->string('image')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('icon_svg')->nullable();
            $table->string('stat1_num')->nullable();
            $table->string('stat1_label')->nullable();
            $table->string('stat2_num')->nullable();
            $table->string('stat2_label')->nullable();
            $table->string('stat3_num')->nullable();
            $table->string('stat3_label')->nullable();
            $table->string('stat4_num')->nullable();
            $table->string('stat4_label')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_home')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

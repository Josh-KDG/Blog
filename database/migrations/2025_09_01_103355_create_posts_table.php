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
        Schema::create('posts', function (Blueprint $table) {
 
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable(); // résumé
            $table->longText('content'); // contenu principal
            $table->string('featured_image')->nullable();
            $table->string('featured_image_alt')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // Statut et visibilité
            $table->enum('status', ['draft', 'published', 'scheduled', 'archived'])->default('draft');
            $table->enum('visibility', ['public', 'private', 'password'])->default('public');
            $table->string('password')->nullable();

            // Dates importantes
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();

            // Relations
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            // Statistiques
            $table->integer('views_count')->default(0);
            $table->integer('likes_count')->default(0);
            $table->integer('comments_count')->default(0);
            $table->integer('reading_time')->default(0);

            // Paramètres
            $table->boolean('allow_comments')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_sticky')->default(false);

            $table->timestamps();

            // Index
            $table->index('slug', 'idx_slug');
            $table->index('status', 'idx_status');
            $table->index('published_at', 'idx_published');
            $table->index('author_id', 'idx_author');
            $table->index('category_id', 'idx_category');
            $table->index('is_featured', 'idx_featured');

            // Pour recherche plein texte
            $table->fullText(['title', 'excerpt', 'content'], 'idx_search');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

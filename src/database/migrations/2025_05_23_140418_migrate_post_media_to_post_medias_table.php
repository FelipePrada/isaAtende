<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migra os dados de posts para post_medias
        $posts = DB::table('posts')->whereNotNull('media_path')->get();

        foreach ($posts as $post) {
            DB::table('post_medias')->insert([
                'post_id' => $post->id,
                'media_path' => $post->media_path,
                'media_type' => $post->media_type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Remove as colunas antigas se desejar
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('media_path');
            $table->dropColumn('media_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Adiciona as colunas novamente
        Schema::table('posts', function (Blueprint $table) {
            $table->string('media_path')->nullable();
            $table->enum('media_type', ['image', 'video'])->nullable();
        });

        // Opcional: migrar de volta os dados da primeira mídia
        $postMedias = DB::table('post_medias')->get();

        foreach ($postMedias as $media) {
            // Só insere se o post ainda não tiver as colunas preenchidas
            DB::table('posts')->where('id', $media->post_id)->update([
                'media_path' => $media->media_path,
                'media_type' => $media->media_type,
            ]);
        }
    }
};
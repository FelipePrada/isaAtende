<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // Limpa todos os registros da tabela
        DB::table('profiles')->truncate();

        DB::table('profiles')->insert([
            ['name' => 'admin'],
            ['name' => 'pai'],
            ['name' => 'escola'],
        ]);
    }

    public function down(): void {
        Schema::dropIfExists('profiles');
    }
};

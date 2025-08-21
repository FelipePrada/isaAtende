<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        DB::table('profiles')->insert([
            ['name' => 'admin'],
            ['name' => 'arquiteta'],
            ['name' => 'prestador'],
            ['name' => 'fornecedor'],
        ]);
    }

    public function down(): void {
        Schema::dropIfExists('profiles');
    }
};

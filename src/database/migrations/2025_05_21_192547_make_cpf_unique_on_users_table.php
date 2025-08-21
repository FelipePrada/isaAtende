<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up() {
        Schema::table('users', function (Blueprint $table) {
            $table->unique('cpf');
        });
    }

    public function down() {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['cpf']);
        });
    }
};

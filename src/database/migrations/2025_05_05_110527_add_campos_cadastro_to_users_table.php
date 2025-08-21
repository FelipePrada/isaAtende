<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->date('birthdate');
            $table->string('phone');
            $table->string('socials');
            $table->text('to_learn')->nullable();
            $table->text('to_teach')->nullable();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'birthdate',
                'phone',
                'socials',
                'to_learn',
                'to_teach',
            ]);
        });
    }
};

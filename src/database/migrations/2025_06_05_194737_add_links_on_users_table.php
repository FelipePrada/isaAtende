<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'link_1')) {
                $table->string('link_1')->nullable()->after('contact_email');
            }
            if (!Schema::hasColumn('users', 'link_2')) {
                $table->string('link_2')->nullable()->after('link_1');
            }
            if (!Schema::hasColumn('users', 'link_3')) {
                $table->string('link_3')->nullable()->after('link_2');
            }
        });
    }

    public function down() {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'link_1',
                'link_2',
                'link_3'
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'name_contact_1')) {
                $table->string('name_contact_1')->nullable()->after('contact_email');
            }
            if (!Schema::hasColumn('users', 'name_contact_2')) {
                $table->string('name_contact_2')->nullable()->after('name_contact_1');
            }
            if (!Schema::hasColumn('users', 'name_contact_3')) {
                $table->string('name_contact_3')->nullable()->after('name_contact_2');
            }
        });
    }

    public function down() {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'name_contact_1',
                'name_contact_2',
                'name_contact_3'
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSupplierFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'cnpj')) {
                $table->string('cnpj')->nullable()->unique()->after('cpf');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable()->after('cnpj');
            }
            if (!Schema::hasColumn('users', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('address');
            }
            if (!Schema::hasColumn('users', 'whatsapp_1')) {
                $table->string('whatsapp_1')->nullable()->after('contact_email');
            }
            if (!Schema::hasColumn('users', 'whatsapp_2')) {
                $table->string('whatsapp_2')->nullable()->after('whatsapp_1');
            }
            if (!Schema::hasColumn('users', 'whatsapp_3')) {
                $table->string('whatsapp_3')->nullable()->after('whatsapp_2');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'cnpj', 'address', 'contact_email',
                'whatsapp_1', 'whatsapp_2', 'whatsapp_3'
            ]);
        });
    }
}

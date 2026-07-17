<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_college', function (Blueprint $table) {
            $table->string('certificate_logo')->nullable()->after('logo');
            $table->string('college_signature')->nullable()->after('certificate_logo');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_college', function (Blueprint $table) {
            $table->dropColumn(['certificate_logo', 'college_signature']);
        });
    }
};

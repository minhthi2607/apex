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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('role_id')->nullable()->after('id');

            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->onDelete('set null');
            $table->string('affiliation')->nullable()->after('position');
            $table->string('company_web')->nullable()->after('affiliation');
            $table->string('address')->nullable()->after('company_web');

        });

      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
            $table->dropColumn('affiliation');
            $table->dropColumn('company_web');
            $table->dropColumn('address');
        });
    }
};

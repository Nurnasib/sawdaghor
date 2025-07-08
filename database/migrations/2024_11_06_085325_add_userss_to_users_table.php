<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserssToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('Mother_name')->nullable();
            $table->string('Father_name')->nullable();
            $table->date('Date_of_birth')->nullable();
            $table->boolean('status')->default(false);
            $table->string('company_name')->nullable();
            $table->string('company_address')->nullable();
            $table->string('unique_id')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('business_type')->nullable();
            $table->string('Trade_license')->nullable();
            $table->string('Tin_certificate')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('owner_image')->nullable();
            $table->string('nid_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
}

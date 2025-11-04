<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('workperson_banks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workperson_id');
            $table->string('account_holder');
            $table->string('account_number');
            $table->string('bank_name');
            $table->string('branch_code'); // IFSC
            $table->string('account_type');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('workperson_banks');
    }
};

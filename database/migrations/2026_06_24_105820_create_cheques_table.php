<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChequesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cheques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('beneficiary_name', 100);
            $table->unsignedInteger('amount_jd');
            $table->unsignedSmallInteger('amount_fils')->default(0);
            $table->enum('currency', ['JD', 'USD', 'EUR']);
            $table->string('paid_for', 200)->nullable();
            $table->date('cheque_date');
            $table->string('bank', 100);
            $table->string('country', 100);
            $table->string('line_type', 60)->nullable();
            $table->string('signatory_name', 100)->nullable();
            $table->string('font_type', 50)->default('Cairo');
            $table->string('amount_in_words', 500);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cheques');
    }
}

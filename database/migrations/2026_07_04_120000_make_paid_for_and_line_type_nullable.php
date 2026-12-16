<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MakePaidForAndLineTypeNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            // Disable foreign keys temporarily
            DB::statement('PRAGMA foreign_keys=OFF;');

            // Rename old table
            Schema::rename('cheques', 'cheques_old');

            // Create new table with nullable columns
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

            // Copy data over
            DB::statement('INSERT INTO cheques (id, user_id, beneficiary_name, amount_jd, amount_fils, currency, paid_for, cheque_date, bank, country, line_type, signatory_name, font_type, amount_in_words, created_at, updated_at) SELECT id, user_id, beneficiary_name, amount_jd, amount_fils, currency, paid_for, cheque_date, bank, country, line_type, signatory_name, font_type, amount_in_words, created_at, updated_at FROM cheques_old;');

            // Drop old table
            Schema::dropIfExists('cheques_old');

            // Re-enable foreign keys
            DB::statement('PRAGMA foreign_keys=ON;');
        } else {
            // For MySQL (live server)
            DB::statement('ALTER TABLE cheques MODIFY COLUMN paid_for VARCHAR(200) NULL;');
            DB::statement('ALTER TABLE cheques MODIFY COLUMN line_type VARCHAR(60) NULL;');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No-op
    }
}

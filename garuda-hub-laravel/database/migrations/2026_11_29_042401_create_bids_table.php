<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('bids', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained()->cascadeOnDelete();
        $table->foreignId('developer_id')->constrained('users')->cascadeOnDelete();
        $table->unsignedBigInteger('price');
        $table->unsignedInteger('duration_days');
        $table->text('proposal');
        $table->timestamps();

        $table->unique(['project_id', 'developer_id']); // 1 developer = 1 bid per proyek
    });

    if (DB::getDriverName() === 'mysql') {
        DB::statement('ALTER TABLE bids ADD CONSTRAINT chk_bids_value CHECK (price > 0 AND duration_days > 0)');
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};

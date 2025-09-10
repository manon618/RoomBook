<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('remaining')->default(50);
            $table->timestamps();
        });

        DB::table('inventory')->insert([
            'remaining' => 50,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    public function down(): void {
        Schema::dropIfExists('inventory');
    }
};

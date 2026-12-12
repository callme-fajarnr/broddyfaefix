<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('merches', function (Blueprint $table) {
            $table->unsignedInteger('harga')->nullable()->after('rilisan');
            $table->text('deskripsi')->nullable()->after('harga');
            $table->string('ukuran')->nullable()->after('deskripsi');
            $table->string('size_chart')->nullable()->after('ukuran');

            foreach (range(3, 6) as $i) {
                $table->string("image$i")->nullable()->after('image' . ($i - 1));
            }
        });
    }

    public function down(): void
    {
        Schema::table('merches', function (Blueprint $table) {
            $table->dropColumn(['harga', 'deskripsi', 'ukuran', 'size_chart', 'image3', 'image4', 'image5', 'image6']);
        });
    }
};

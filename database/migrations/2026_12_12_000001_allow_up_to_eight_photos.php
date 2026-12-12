<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('merches', function (Blueprint $table) {
            $table->string('image7')->nullable()->after('image6');
            $table->string('image8')->nullable()->after('image7');
        });

        Schema::table('collabs', function (Blueprint $table) {
            // galeri kini 2-8 foto, jadi foto ke-3 dan seterusnya boleh kosong
            $table->string('image3')->nullable()->change();

            foreach (range(4, 8) as $i) {
                $table->string("image$i")->nullable()->after('image' . ($i - 1));
            }
        });
    }

    public function down(): void
    {
        Schema::table('collabs', function (Blueprint $table) {
            $table->dropColumn(['image4', 'image5', 'image6', 'image7', 'image8']);
        });

        Schema::table('merches', function (Blueprint $table) {
            $table->dropColumn(['image7', 'image8']);
        });
    }
};

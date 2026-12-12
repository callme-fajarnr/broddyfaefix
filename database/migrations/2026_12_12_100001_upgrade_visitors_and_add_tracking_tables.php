<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kunjungan: halaman yang sudah dinormalkan, sumber, perangkat, dan hash pengunjung (bukan IP mentah)
        Schema::table('visitors', function (Blueprint $table) {
            $table->string('page', 30)->nullable()->after('url');
            $table->string('item_id', 36)->nullable()->after('page');
            $table->string('source', 30)->nullable()->after('item_id');
            $table->string('device', 10)->nullable()->after('source');
            $table->string('visitor_hash', 32)->nullable()->after('device');

            $table->index('created_at');
            $table->index(['page', 'created_at']);
            $table->index('visitor_hash');
        });

        // Klik ke luar website (Shopee, Spotify, tiket, dan seterusnya)
        Schema::create('clicks', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 30);
            $table->string('item_id', 36)->nullable();
            $table->string('label')->nullable();
            $table->string('source', 30)->nullable();
            $table->string('device', 10)->nullable();
            $table->string('visitor_hash', 32)->nullable();
            $table->timestamp('created_at')->nullable()->index();

            $table->index(['kind', 'item_id']);
        });

        // Jejak siapa mengubah apa
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->string('action', 30);
            $table->string('subject', 30)->nullable();
            $table->string('label')->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('last_login_at'));
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('clicks');

        Schema::table('visitors', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['page', 'created_at']);
            $table->dropIndex(['visitor_hash']);
            $table->dropColumn(['page', 'item_id', 'source', 'device', 'visitor_hash']);
        });
    }
};

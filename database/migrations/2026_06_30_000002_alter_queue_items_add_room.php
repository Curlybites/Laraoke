<?php

use App\Models\Room;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('queue_items', function (Blueprint $table) {
            $table->unsignedBigInteger('room_id')->nullable()->after('id');
            $table->string('added_by', 50)->nullable()->after('score');
            $table->dropIndex(['status', 'position']);
        });

        $defaultRoom = Room::create(['name' => 'Default Room']);
        DB::table('queue_items')->whereNull('room_id')->update(['room_id' => $defaultRoom->id]);

        Schema::table('queue_items', function (Blueprint $table) {
            $table->unsignedBigInteger('room_id')->nullable(false)->change();
            $table->foreign('room_id')->references('id')->on('rooms')->cascadeOnDelete();
            $table->index(['room_id', 'status', 'position']);
        });
    }

    public function down(): void
    {
        Schema::table('queue_items', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropColumn('room_id');
            $table->dropColumn('added_by');
            $table->dropIndex(['room_id', 'status', 'position']);
            $table->index(['status', 'position']);
        });
    }
};

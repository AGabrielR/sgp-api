<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignUuid('role_uuid')->after('document')->nullable()->references('uuid')->on('roles');
        });

        \Illuminate\Support\Facades\DB::statement("
            UPDATE users
            JOIN (
                SELECT user_uuid, role_uuid
                FROM user_role_event
                GROUP BY user_uuid
            ) AS ure ON users.uuid = ure.user_uuid
            SET users.role_uuid = ure.role_uuid
            WHERE 1;
        ");

        Schema::drop('user_role_event');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('user_role_event', function (Blueprint $table) {
            $table->foreignUuid('role_uuid')->references('uuid')->on('roles');
            $table->foreignUuid('user_uuid')->references('uuid')->on('users');
            $table->foreignUuid('event_uuid')->references('uuid')->on('events');
            $table->unique(['role_uuid', 'user_uuid', 'event_uuid']);
        });

        \Illuminate\Support\Facades\DB::statement("
        INSERT INTO user_role_event (user_uuid, role_uuid, event_uuid)
            SELECT u.uuid, u.role_uuid, e.uuid
            FROM users u
            CROSS JOIN events e;
        ");

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_uuid');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE TABLE password_reset_tokens (email varchar(255) PRIMARY KEY, token varchar(255) NOT NULL, created_at timestamptz NULL)');
        DB::statement('CREATE TABLE sessions (id varchar(255) PRIMARY KEY, user_id bigint NULL, ip_address varchar(45) NULL, user_agent text NULL, payload text NOT NULL, last_activity integer NOT NULL)');
        DB::statement('CREATE INDEX sessions_user_id_idx ON sessions (user_id)');
        DB::statement('CREATE INDEX sessions_last_activity_idx ON sessions (last_activity)');
    }

    public function down(): void
    {
        DB::statement('DROP TABLE sessions');
        DB::statement('DROP TABLE password_reset_tokens');
    }
};

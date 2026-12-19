<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement('ALTER TABLE events ADD COLUMN latitude decimal(9,6) NULL, ADD COLUMN longitude decimal(9,6) NULL');
        DB::statement('ALTER TABLE events ADD CONSTRAINT events_latitude_range CHECK (latitude BETWEEN -90 AND 90)');
        DB::statement('ALTER TABLE events ADD CONSTRAINT events_longitude_range CHECK (longitude BETWEEN -180 AND 180)');
        DB::statement('ALTER TABLE events ADD CONSTRAINT events_coordinates_pair CHECK ((latitude IS NULL) = (longitude IS NULL))');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE events DROP CONSTRAINT events_coordinates_pair, DROP CONSTRAINT events_longitude_range, DROP CONSTRAINT events_latitude_range, DROP COLUMN longitude, DROP COLUMN latitude');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Migrate data from viewing_date + viewing_time to scheduled_at
        DB::statement("
            UPDATE inquiries 
            SET scheduled_at = CONCAT(viewing_date, ' ', viewing_time, ':00') 
            WHERE viewing_date IS NOT NULL 
            AND viewing_time IS NOT NULL 
            AND scheduled_at IS NULL
        ");
    }

    public function down()
    {
        // Optional: You can reverse this if needed
        DB::statement("
            UPDATE inquiries 
            SET viewing_date = DATE(scheduled_at),
                viewing_time = TIME(scheduled_at)
            WHERE scheduled_at IS NOT NULL
        ");
    }
};
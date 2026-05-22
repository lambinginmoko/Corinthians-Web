<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subdivisions', function (Blueprint $table) {
            if (!Schema::hasColumn('subdivisions', 'developer_id')) {
                $table->foreignId('developer_id')->nullable()->constrained('developers')->nullOnDelete()->after('subdivision_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('subdivisions', function (Blueprint $table) {
            if (Schema::hasColumn('subdivisions', 'developer_id')) {
                $table->dropConstrainedForeignId('developer_id');
            }
        });
    }
};



<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_agent')) {
                $table->dropColumn('is_agent');
            }
            if (Schema::hasColumn('users', 'is_agent_verified')) {
                $table->dropColumn('is_agent_verified');
            }
            if (Schema::hasColumn('users', 'agent_verification_code')) {
                $table->dropColumn('agent_verification_code');
            }
            if (Schema::hasColumn('users', 'agent_verification_sent_at')) {
                $table->dropColumn('agent_verification_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_agent')->default(false)->after('is_admin');
            $table->boolean('is_agent_verified')->default(false)->after('is_agent');
            $table->string('agent_verification_code', 10)->nullable()->after('is_agent_verified');
            $table->timestamp('agent_verification_sent_at')->nullable()->after('agent_verification_code');
        });
    }
};



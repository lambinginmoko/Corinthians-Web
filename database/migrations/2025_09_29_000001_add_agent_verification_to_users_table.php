<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_agent')->default(false)->after('is_admin');
            $table->boolean('is_agent_verified')->default(false)->after('is_agent');
            $table->string('agent_verification_code', 10)->nullable()->after('is_agent_verified');
            $table->timestamp('agent_verification_sent_at')->nullable()->after('agent_verification_code');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_agent',
                'is_agent_verified',
                'agent_verification_code',
                'agent_verification_sent_at',
            ]);
        });
    }
};



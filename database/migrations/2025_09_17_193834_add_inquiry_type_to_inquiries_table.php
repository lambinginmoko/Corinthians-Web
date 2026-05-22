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
        Schema::table('inquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('inquiries', 'inquiry_type')) {
                $table->enum('inquiry_type', ['inquiry', 'negotiation'])->default('inquiry')->after('status');
            }
            if (!Schema::hasColumn('inquiries', 'negotiation_message')) {
                $table->text('negotiation_message')->nullable()->after('message');
            }
            if (!Schema::hasColumn('inquiries', 'decline_reason')) {
                $table->text('decline_reason')->nullable()->after('negotiation_message');
            }
            if (!Schema::hasColumn('inquiries', 'confirm_message')) {
                $table->text('confirm_message')->nullable()->after('decline_reason');
            }
            if (!Schema::hasColumn('inquiries', 'reschedule_message')) {
                $table->text('reschedule_message')->nullable()->after('confirm_message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            if (Schema::hasColumn('inquiries', 'inquiry_type')) {
                $table->dropColumn('inquiry_type');
            }
            if (Schema::hasColumn('inquiries', 'negotiation_message')) {
                $table->dropColumn('negotiation_message');
            }
            if (Schema::hasColumn('inquiries', 'decline_reason')) {
                $table->dropColumn('decline_reason');
            }
            if (Schema::hasColumn('inquiries', 'confirm_message')) {
                $table->dropColumn('confirm_message');
            }
            if (Schema::hasColumn('inquiries', 'reschedule_message')) {
                $table->dropColumn('reschedule_message');
            }
        });
    }
};

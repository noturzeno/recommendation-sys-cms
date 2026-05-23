<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_us_submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_us_submissions', 'subject')) {
                $table->string('subject')->nullable()->after('email');
            }
            if (! Schema::hasColumn('contact_us_submissions', 'phone')) {
                $table->string('phone', 20)->nullable()->after('subject');
            }
            if (! Schema::hasColumn('contact_us_submissions', 'company')) {
                $table->string('company')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('contact_us_submissions', 'status')) {
                $table->string('status', 20)->default('unread')->after('message');
            }
            if (! Schema::hasColumn('contact_us_submissions', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('status');
            }
            if (! Schema::hasColumn('contact_us_submissions', 'response')) {
                $table->text('response')->nullable()->after('admin_notes');
            }
            if (! Schema::hasColumn('contact_us_submissions', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('response');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_us_submissions', function (Blueprint $table) {
            $columns = ['subject', 'phone', 'company', 'status', 'admin_notes', 'response', 'replied_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('contact_us_submissions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

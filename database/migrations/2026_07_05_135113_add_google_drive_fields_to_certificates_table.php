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
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('pdf_path')->nullable()->change();
            $table->string('pdf_upload_status')->default('pending')->after('pdf_path');
            $table->string('drive_file_id')->nullable()->after('pdf_upload_status');
            $table->string('drive_url')->nullable()->after('drive_file_id');
            $table->text('drive_upload_error')->nullable()->after('drive_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['pdf_upload_status', 'drive_file_id', 'drive_url', 'drive_upload_error']);
            $table->string('pdf_path')->nullable(false)->change();
        });
    }
};

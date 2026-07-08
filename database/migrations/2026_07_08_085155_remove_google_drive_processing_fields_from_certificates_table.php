<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * The certificate PDF is no longer uploaded through the app and pushed
     * to Google Drive by a background job — the admin now uploads it to
     * Drive themselves and pastes the shareable link directly into
     * `drive_url`. Everything that supported the automated pipeline
     * (local staging path, processing status, the Drive API file id, and
     * the last error message) is no longer meaningful.
     */
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['pdf_path', 'pdf_upload_status', 'drive_file_id', 'drive_upload_error']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('pdf_path')->nullable()->after('video_url');
            $table->string('pdf_upload_status')->default('pending')->after('pdf_path');
            $table->string('drive_file_id')->nullable()->after('pdf_upload_status');
            $table->text('drive_upload_error')->nullable()->after('drive_url');
        });
    }
};

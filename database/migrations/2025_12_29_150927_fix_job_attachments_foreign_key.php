<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_attachments', function (Blueprint $table) {
            // Drop the old foreign key (assuming checking standard naming or just try catch in logic if unsure, but standard is table_column_foreign)
            // The error showed: job_attachments_job_id_foreign
            $table->dropForeign('job_attachments_job_id_foreign');

            // Re-add the foreign key referencing job_tasks
            $table->foreign('job_id')
                ->references('id')
                ->on('job_tasks')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_attachments', function (Blueprint $table) {
            $table->dropForeign(['job_id']); // Drops the one we added

            // Restore the old one (pointing to jobs)
            $table->foreign('job_id')
                ->references('id')
                ->on('jobs')
                ->onDelete('cascade');
        });
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| CMS workflow tables.
|
| content_revisions: every editorial change is a versioned snapshot of a whole
| content item (lesson, grammar point, vocabulary). The live tables only change when
| an admin publishes a revision, so published pages never show half-finished edits.
|
| audit_logs: append-only record of privileged actions. The application never
| updates or deletes rows (enforced in the model).
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('revisionable_type', 64);
            $table->unsignedBigInteger('revisionable_id');
            $table->unsignedInteger('version');
            $table->string('status', 32);
            $table->json('snapshot');
            $table->string('change_summary', 500)->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['revisionable_type', 'revisionable_id', 'version'], 'content_revisions_version_unique');
            $table->index(['status', 'submitted_at']);
            $table->index(['revisionable_type', 'revisionable_id', 'status'], 'content_revisions_open_index');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 64);
            $table->string('subject_type', 64)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_label', 255)->nullable();
            $table->json('changes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['action', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('content_revisions');
    }
};

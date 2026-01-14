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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')->nullable()
                ->constrained('projects')->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status')->default('backlog');   // backlog/in_progress/review/done/blocked
            $table->string('priority')->default('medium');  // low/medium/high/urgent

            $table->foreignId('assignee_id')->nullable()
                ->constrained('users')->nullOnDelete();

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            $table->date('due_date')->nullable();
            $table->unsignedSmallInteger('estimate_hours')->nullable();
            $table->unsignedTinyInteger('progress_current')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'priority']);
            $table->index(['assignee_id', 'due_date']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

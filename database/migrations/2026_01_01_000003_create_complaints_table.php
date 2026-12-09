<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id(); $table->string('complaint_code')->unique();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title',150); $table->text('description'); $table->string('location',180);
            $table->string('photo_path')->nullable();
            $table->enum('status',['Pending','Assigned','In Progress','Resolved','Closed','Rejected'])->default('Pending');
            $table->enum('priority',['Low','Normal','High','Urgent'])->default('Normal');
            $table->text('staff_remarks')->nullable(); $table->text('completion_notes')->nullable();
            $table->timestamp('resolved_at')->nullable(); $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->index(['status','created_at']);
            $table->index(['assigned_to','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('complaints'); }
};

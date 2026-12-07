<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('laptop_assignments',function(Blueprint $t){$t->id();$t->foreignId('laptop_id')->constrained()->restrictOnDelete();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->dateTime('assigned_at');$t->dateTime('returned_at')->nullable();$t->foreignId('assigned_by')->constrained('users')->restrictOnDelete();$t->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();$t->text('assignment_remarks')->nullable();$t->text('return_remarks')->nullable();$t->timestamps();$t->index(['laptop_id','returned_at']);$t->index(['user_id','returned_at']);});
  Schema::create('tickets',function(Blueprint $t){$t->id();$t->string('ticket_number',50)->unique();$t->foreignId('laptop_id')->constrained()->restrictOnDelete();$t->foreignId('raised_by')->constrained('users')->restrictOnDelete();$t->enum('issue_type',['hardware','software']);$t->text('issue_details');$t->text('remarks')->nullable();$t->enum('status',['open','in_progress','resolved'])->default('open');$t->timestamps();$t->index(['laptop_id','status']);$t->index(['status','created_at']);});
  Schema::create('ticket_resolutions',function(Blueprint $t){$t->id();$t->foreignId('ticket_id')->unique()->constrained()->restrictOnDelete();$t->text('resolution_details');$t->text('resolution_remarks')->nullable();$t->foreignId('resolved_by')->constrained('users')->restrictOnDelete();$t->dateTime('resolved_at');$t->timestamps();});
  Schema::create('ticket_status_histories',function(Blueprint $t){$t->id();$t->foreignId('ticket_id')->constrained()->restrictOnDelete();$t->string('old_status',30)->nullable();$t->string('new_status',30);$t->foreignId('changed_by')->constrained('users')->restrictOnDelete();$t->text('remarks')->nullable();$t->dateTime('changed_at');$t->index(['ticket_id','changed_at']);});
 }
 public function down(): void {Schema::dropIfExists('ticket_status_histories');Schema::dropIfExists('ticket_resolutions');Schema::dropIfExists('tickets');Schema::dropIfExists('laptop_assignments');}
};

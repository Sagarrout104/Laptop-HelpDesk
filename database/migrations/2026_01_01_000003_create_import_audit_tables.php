<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('import_logs',function(Blueprint $t){$t->id();$t->foreignId('imported_by')->constrained('users')->restrictOnDelete();$t->string('file_name');$t->string('file_path')->nullable();$t->unsignedInteger('total_rows')->default(0);$t->unsignedInteger('success_count')->default(0);$t->unsignedInteger('failed_count')->default(0);$t->string('import_status',30);$t->timestamps();});
  Schema::create('import_error_logs',function(Blueprint $t){$t->id();$t->foreignId('import_log_id')->constrained()->cascadeOnDelete();$t->unsignedInteger('row_number');$t->string('laptop_code',100)->nullable();$t->text('error_message');$t->json('row_data')->nullable();$t->timestamp('created_at')->useCurrent();});
  Schema::create('audit_logs',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('action',100);$t->string('module',100);$t->string('entity_type',150)->nullable();$t->unsignedBigInteger('entity_id')->nullable();$t->json('old_values')->nullable();$t->json('new_values')->nullable();$t->string('ip_address',45)->nullable();$t->text('user_agent')->nullable();$t->timestamp('created_at')->useCurrent();$t->index(['module','created_at']);$t->index(['user_id','created_at']);});
 }
 public function down(): void {Schema::dropIfExists('audit_logs');Schema::dropIfExists('import_error_logs');Schema::dropIfExists('import_logs');}
};

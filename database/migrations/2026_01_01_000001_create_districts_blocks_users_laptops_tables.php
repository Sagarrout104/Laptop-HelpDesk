<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('districts', function(Blueprint $t){$t->id();$t->string('district_code',30)->unique();$t->string('name',150);$t->boolean('is_active')->default(true);$t->timestamps();});
  Schema::create('blocks', function(Blueprint $t){$t->id();$t->foreignId('district_id')->constrained()->restrictOnDelete();$t->string('block_code',30)->unique();$t->string('name',150);$t->boolean('is_active')->default(true);$t->timestamps();$t->index(['district_id','name']);});
  Schema::create('users', function(Blueprint $t){$t->id();$t->string('employee_id',50)->nullable()->unique();$t->string('name',150);$t->string('username',100)->unique();$t->string('email',150)->nullable()->unique();$t->string('password');$t->string('mobile',20)->nullable();$t->boolean('is_active')->default(true);$t->timestamp('email_verified_at')->nullable();$t->rememberToken();$t->timestamps();$t->softDeletes();});
  Schema::create('laptops', function(Blueprint $t){$t->id();$t->string('laptop_code',100)->unique();$t->string('laptop_name',150);$t->string('model',150)->nullable();$t->string('serial_number',150)->nullable()->unique();$t->string('manufacturer',100)->nullable();$t->string('processor',150)->nullable();$t->string('ram',50)->nullable();$t->string('storage',50)->nullable();$t->date('purchase_date')->nullable();$t->date('warranty_expiry_date')->nullable();$t->foreignId('block_id')->constrained()->restrictOnDelete();$t->string('asset_status',30)->default('Active');$t->text('remarks')->nullable();$t->foreignId('created_by')->constrained('users')->restrictOnDelete();$t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();$t->timestamps();$t->softDeletes();$t->index(['block_id','laptop_code']);});
 }
 public function down(): void {Schema::dropIfExists('laptops');Schema::dropIfExists('users');Schema::dropIfExists('blocks');Schema::dropIfExists('districts');}
};

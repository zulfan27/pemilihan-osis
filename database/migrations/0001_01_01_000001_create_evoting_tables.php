<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('admins',function(Blueprint $t){$t->id();$t->string('username',50)->unique();$t->string('password');$t->timestamps();});
  Schema::create('candidates',function(Blueprint $t){$t->id();$t->unsignedInteger('nomor_urut')->unique();$t->string('nama',100);$t->string('kelas',30)->nullable();$t->string('foto')->nullable();$t->text('visi');$t->text('misi');$t->timestamps();});
  Schema::create('voters',function(Blueprint $t){$t->id();$t->string('nama',100);$t->string('kelas',30);$t->string('token',50)->unique();$t->string('rfid_uid',100)->nullable()->unique();$t->boolean('status_memilih')->default(false);$t->timestamps();});
  Schema::create('votes',function(Blueprint $t){$t->id();$t->foreignId('voter_id')->unique()->constrained('voters')->cascadeOnDelete();$t->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete();$t->timestamp('created_at');});
  Schema::create('settings',function(Blueprint $t){$t->id();$t->enum('status_pemilihan',['dibuka','ditutup'])->default('ditutup');$t->timestamps();});
 }
 public function down(): void { Schema::dropIfExists('votes');Schema::dropIfExists('settings');Schema::dropIfExists('voters');Schema::dropIfExists('candidates');Schema::dropIfExists('admins'); }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users', function(Blueprint $t){$t->id();$t->string('nama',60);$t->string('username',30)->unique();$t->string('password');$t->string('role',10)->default('warga');$t->char('rt',3)->nullable();$t->char('rw',3)->nullable();$t->unsignedBigInteger('saldo')->default(0);$t->unsignedBigInteger('poin')->default(0);$t->string('no_wa',20)->nullable();$t->char('warna',7)->default('#0f172a');$t->boolean('foto')->default(false);$t->string('tema',10)->default('terang');$t->rememberToken();$t->timestamps();});
  Schema::create('jenis',function(Blueprint $t){$t->id();$t->string('nama',40);$t->string('kategori',15)->default('anorganik');$t->unsignedInteger('harga_kg');$t->unsignedInteger('poin_kg');});
  Schema::create('setoran',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained('users');$t->foreignId('jenis_id')->constrained('jenis');$t->decimal('kg',8,2);$t->unsignedBigInteger('rupiah');$t->unsignedBigInteger('poin');$t->foreignId('petugas_id')->nullable()->constrained('users');$t->timestamp('dibuat')->useCurrent();$t->index(['user_id','dibuat']);});
  Schema::create('penarikan',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained('users');$t->unsignedBigInteger('jumlah');$t->string('status',15)->default('menunggu');$t->timestamp('dibuat')->useCurrent();$t->dateTime('diproses')->nullable();$t->foreignId('diproses_oleh')->nullable()->constrained('users');$t->index(['user_id','status']);});
  Schema::create('jadwal',function(Blueprint $t){$t->id();$t->char('rw',3);$t->date('tanggal');$t->string('jam',20)->nullable();$t->string('lokasi',100);$t->index(['rw','tanggal']);});
  Schema::create('ajuan_jemput',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained('users');$t->string('pesan',200);$t->string('status',20)->default('baru');$t->timestamp('dibuat')->useCurrent();});
  Schema::create('pengumuman',function(Blueprint $t){$t->id();$t->string('judul',80);$t->string('isi',500);$t->timestamp('dibuat')->useCurrent();});
  Schema::create('login_gagal',function(Blueprint $t){$t->id();$t->string('ip',45);$t->string('username',30);$t->timestamp('waktu')->useCurrent();$t->index(['ip','username','waktu']);});
 }
 public function down(): void { foreach(['login_gagal','pengumuman','ajuan_jemput','jadwal','penarikan','setoran','jenis','users'] as $t) Schema::dropIfExists($t); }
};

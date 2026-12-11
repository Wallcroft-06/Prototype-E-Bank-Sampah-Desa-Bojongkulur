<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  DB::table('users')->insert([
   ['nama'=>'Petugas Kelurahan','username'=>'admin','password'=>Hash::make('admin123'),'role'=>'admin','saldo'=>0,'poin'=>0],
   ['nama'=>'Admin RW 005','username'=>'rw005','password'=>Hash::make('warga123'),'role'=>'rw','rw'=>'005','saldo'=>0,'poin'=>0],
   ['nama'=>'Budi Santoso','username'=>'budi','password'=>Hash::make('warga123'),'role'=>'warga','rt'=>'001','rw'=>'005','saldo'=>0,'poin'=>0],
  ]);
  DB::table('jenis')->insert([
   ['nama'=>'Kardus','kategori'=>'anorganik','harga_kg'=>2000,'poin_kg'=>20],
   ['nama'=>'Botol plastik','kategori'=>'anorganik','harga_kg'=>3000,'poin_kg'=>30],
   ['nama'=>'Kertas','kategori'=>'anorganik','harga_kg'=>1500,'poin_kg'=>15],
   ['nama'=>'Kaleng','kategori'=>'anorganik','harga_kg'=>4000,'poin_kg'=>40],
   ['nama'=>'Minyak jelantah','kategori'=>'anorganik','harga_kg'=>4000,'poin_kg'=>40],
   ['nama'=>'Residu (bahan RDF)','kategori'=>'residu','harga_kg'=>500,'poin_kg'=>5],
   ['nama'=>'Duplex','kategori'=>'anorganik','harga_kg'=>1200,'poin_kg'=>12],
   ['nama'=>'Gelas plastik','kategori'=>'anorganik','harga_kg'=>2500,'poin_kg'=>25],
   ['nama'=>'Besi','kategori'=>'anorganik','harga_kg'=>3500,'poin_kg'=>35],
   ['nama'=>'Aluminium','kategori'=>'anorganik','harga_kg'=>9000,'poin_kg'=>90],
  ]);
  DB::table('pengumuman')->insert(['judul'=>'Selamat datang','isi'=>'Setor sampah terpilah, kumpulkan poin, dan dukung lingkungan Bojongkulur.','dibuat'=>now()]);
 }
}

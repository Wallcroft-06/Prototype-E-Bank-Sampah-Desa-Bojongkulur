<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DataBankController extends Controller
{
    private function scope(Request $r): string { return $r->user()->role === 'rw' ? (string) $r->user()->rw : ''; }

    private function audit(Request $r, string $action, string $type, ?int $id, ?int $subject, ?array $before, ?array $after): void
    {
        DB::table('audit_log')->insert([
            'actor_id' => $r->user()?->id,
            'subject_user_id' => $subject,
            'action' => $action,
            'entity_type' => $type,
            'entity_id' => $id,
            'before_data' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
            'after_data' => $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => $r->ip(),
            'created_at' => now(),
        ]);
    }

    /* ---------- NASABAH ---------- */
    public function nasabah(Request $r)
    {
        $sc = $this->scope($r);
        $base = User::where('role', 'warga')->when($sc, fn ($q) => $q->where('rw', $sc));
        $total = (clone $base)->count();
        $rwList = (clone $base)->whereNotNull('rw')->distinct()->orderBy('rw')->pluck('rw');
        $cari = trim((string) $r->query('cari'));
        $items = $base
            ->when($r->filled('rw'), fn ($q) => $q->where('rw', $r->query('rw')))
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w->where('nama', 'like', "%$cari%")->orWhere('username', 'like', "%$cari%")->orWhere('rt', 'like', "%$cari%")))
            ->orderBy(...(['saldo' => ['saldo', 'desc'], 'nama' => ['nama', 'asc'], 'baru' => ['id', 'desc']][$r->query('urut')] ?? ['poin', 'desc']))
            ->limit(300)->get();
        return view('staff.nasabah', compact('items', 'rwList', 'total', 'sc'));
    }

    public function storeNasabah(Request $r)
    {
        $r->merge(['username' => strtolower(trim((string) $r->input('username')))]);
        $d = $r->validate([
            'nama' => 'required|string|max:60',
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.-]+$/', 'unique:users,username'],
            'rt' => 'required|digits:3', 'rw' => 'required|digits:3', 'no_wa' => 'nullable|string|max:20',
        ]);
        if ($sc = $this->scope($r)) $d['rw'] = $sc;
        $pass = 'warga123';
        $id = DB::table('users')->insertGetId($d + ['password' => Hash::make($pass), 'role' => 'warga', 'saldo' => 0, 'poin' => 0, 'warna' => '#0f172a', 'foto' => 0, 'tema' => 'terang', 'password_changed_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $this->audit($r, 'nasabah.didaftarkan', 'users', $id, $id, null, ['nama' => $d['nama'], 'username' => $d['username'], 'rt' => $d['rt'], 'rw' => $d['rw']]);
        return back()->with('success', "Nasabah {$d['nama']} terdaftar. Username: {$d['username']} · Password awal: $pass");
    }

    public function updateNasabah(Request $r, int $id)
    {
        $sc = $this->scope($r);
        $w = User::where('id', $id)->where('role', 'warga')->when($sc, fn ($q) => $q->where('rw', $sc))->firstOrFail();
        $d = $r->validate(['nama' => 'required|string|max:60', 'rt' => 'required|digits:3', 'rw' => 'required|digits:3', 'no_wa' => 'nullable|string|max:20']);
        if ($sc) $d['rw'] = $sc;
        $before = $w->only(['nama', 'rt', 'rw', 'no_wa']);
        $w->update($d);
        $this->audit($r, 'nasabah.diubah', 'users', $id, $id, $before, $d);
        return back()->with('success', 'Data nasabah diperbarui.');
    }

    public function deleteNasabah(Request $r, int $id)
    {
        $sc = $this->scope($r);
        $w = User::where('id', $id)->where('role', 'warga')->when($sc, fn ($q) => $q->where('rw', $sc))->firstOrFail();
        foreach (['setoran', 'penarikan', 'ajuan_jemput'] as $t) {
            if (DB::table($t)->where('user_id', $id)->exists()) return back()->with('error', 'Nasabah sudah punya riwayat transaksi, tidak bisa dihapus.');
        }
        $this->audit($r, 'nasabah.dihapus', 'users', $id, null, ['nama' => $w->nama, 'username' => $w->username, 'rt' => $w->rt, 'rw' => $w->rw], null);
        $w->delete();
        return back()->with('success', 'Nasabah dihapus.');
    }

    /* ---------- UNIT & LOKASI ---------- */
    private function unitRules(): array
    {
        return [
            'nama_unit' => 'required|string|max:150',
            'jenis_unit' => 'required|in:Induk,Unit',
            'cakupan_rw' => ['required', 'regex:/^(Semua RW|\d{3})$/'],
            'alamat' => 'nullable|string|max:255',
            'jam_layanan' => 'nullable|string|max:100',
        ];
    }

    public function unit(Request $r)
    {
        $sc = $this->scope($r);
        $units = DB::table('unit_bank_sampah')
            ->when($sc, fn ($q) => $q->where(fn ($w) => $w->where('cakupan_rw', $sc)->orWhere('cakupan_rw', 'Semua RW')))
            ->orderByRaw("jenis_unit = 'Induk' desc")->orderBy('cakupan_rw')->orderBy('nama_unit')
            ->get();
        return view('staff.unit', compact('units'));
    }

    public function storeUnit(Request $r)
    {
        $d = $r->validate($this->unitRules());
        $id = DB::table('unit_bank_sampah')->insertGetId($d);
        $this->audit($r, 'unit.ditambah', 'unit_bank_sampah', $id, null, null, $d);
        return back()->with('success', 'Unit ditambahkan.');
    }

    public function updateUnit(Request $r, int $id)
    {
        $before = DB::table('unit_bank_sampah')->where('id', $id)->first();
        abort_if(!$before, 404);
        $d = $r->validate($this->unitRules());
        DB::table('unit_bank_sampah')->where('id', $id)->update($d);
        $this->audit($r, 'unit.diubah', 'unit_bank_sampah', $id, null, (array) $before, $d);
        return back()->with('success', 'Unit diperbarui.');
    }

    public function deleteUnit(Request $r, int $id)
    {
        $before = DB::table('unit_bank_sampah')->where('id', $id)->first();
        abort_if(!$before, 404);
        DB::table('unit_bank_sampah')->where('id', $id)->delete();
        $this->audit($r, 'unit.dihapus', 'unit_bank_sampah', $id, null, (array) $before, null);
        return back()->with('success', 'Unit dihapus.');
    }
}

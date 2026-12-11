<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BankSampahController extends Controller
{
    private function scope(Request $r): string { return $r->user()->role==='rw' ? (string)$r->user()->rw : ''; }

    private function writeAudit(Request $r, string $action, string $type, ?int $id = null, ?int $subject = null, ?array $before = null, ?array $after = null): void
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
    
public function publicHome()
{
    $start = now()->startOfMonth();
    $end = now()->endOfMonth();

    $announcements = DB::table('pengumuman')
        ->latest('id')
        ->limit(3)
        ->get();

    $totalWarga = DB::table('users')
        ->where('role', 'warga')
        ->count();

    $stats = DB::table('setoran')
        ->whereBetween('dibuat', [$start, $end])
        ->selectRaw('
            COALESCE(SUM(kg), 0) as kg,
            COALESCE(SUM(rupiah), 0) as rupiah,
            COUNT(*) as transaksi
        ')
        ->first();

    return view('public', compact(
        'announcements',
        'totalWarga',
        'stats'
    ));
}

    public function loginForm(){
        if (Auth::check()) return redirect()->route(Auth::user()->role === 'warga' ? 'dashboard' : 'staff.dashboard');
        return view('auth.login');
    }
    public function login(Request $r) {
        $data=$r->validate(['username'=>'required|string|max:30','password'=>'required|string']);
        if (!Auth::attempt($data, false)) {
            DB::table('login_gagal')->insert(['ip'=>$r->ip() ?? 'unknown','username'=>$data['username'],'waktu'=>now()]);
            throw ValidationException::withMessages(['username'=>'Username atau password salah.']);
        }
        $r->session()->regenerate();
        return redirect()->intended(route($r->user()->role === 'warga' ? 'dashboard' : 'staff.dashboard'));
    }
    public function registerForm(){
        if (Auth::check()) return redirect()->route(Auth::user()->role === 'warga' ? 'dashboard' : 'staff.dashboard');
        return view('auth.register');
    }
    public function register(Request $r) {
        $rt = str_pad(preg_replace('/\D/', '', (string) $r->input('rt')), 3, '0', STR_PAD_LEFT);
        $rw = str_pad(preg_replace('/\D/', '', (string) $r->input('rw')), 3, '0', STR_PAD_LEFT);
        $r->merge([
            'username' => strtolower(trim((string) $r->input('username'))),
            'rt' => $rt,
            'rw' => $rw,
        ]);
        $d = $r->validate([
            'nama' => 'required|string|max:60',
            'username' => ['required','string','min:3','max:30','regex:/^[a-z0-9_.-]+$/','unique:users,username'],
            'rt' => 'required|digits:3',
            'rw' => 'required|digits:3',
            'no_wa' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|max:64|confirmed',
        ]);
        $id = DB::table('users')->insertGetId([
            'nama' => $d['nama'],
            'username' => $d['username'],
            'password' => Hash::make($d['password']),
            'role' => 'warga',
            'rt' => $d['rt'],
            'rw' => $d['rw'],
            'no_wa' => $d['no_wa'] ?? null,
            'saldo' => 0,
            'poin' => 0,
            'warna' => '#0f172a',
            'foto' => 0,
            'tema' => 'terang',
            'password_changed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->writeAudit($r, 'akun.didaftarkan', 'users', $id, $id, null, ['nama' => $d['nama'], 'username' => $d['username'], 'rt' => $d['rt'], 'rw' => $d['rw']]);
        Auth::loginUsingId($id);
        $r->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di e-Bank Sampah Desa Bojongkulur.');
    }
    public function logout(Request $r){ Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect()->route('home'); }
    public function dashboard(Request $r) {
        $u=$r->user();
        if($u->role!=='warga') return redirect()->route('staff.dashboard');
        $history=DB::table('setoran')->join('jenis','jenis.id','=','setoran.jenis_id')->where('setoran.user_id',$u->id)->orderByDesc('setoran.id')->limit(20)->get(['setoran.*','jenis.nama as jenis']);
        $withdrawals=DB::table('penarikan')->where('user_id',$u->id)->latest('id')->limit(5)->get();
        $pickups=DB::table('ajuan_jemput')->where('user_id',$u->id)->latest('id')->limit(5)->get();
        $schedules=DB::table('jadwal')->where('rw',$u->rw)->whereDate('tanggal','>=',today())->orderBy('tanggal')->limit(5)->get();
        return view('warga.dashboard',compact('u','history','withdrawals','pickups','schedules'));
    }
    public function staffDashboard(Request $r) {
        $sc=$this->scope($r);
        $users=User::where('role','warga')->when($sc,fn($q)=>$q->where('rw',$sc))->count();
        $balance=User::where('role','warga')->when($sc,fn($q)=>$q->where('rw',$sc))->sum('saldo');
        $pending=DB::table('penarikan')->join('users','users.id','=','penarikan.user_id')->where('status','menunggu')->when($sc,fn($q)=>$q->where('users.rw',$sc))->count();
        $recent=DB::table('setoran')->join('users','users.id','=','setoran.user_id')->join('jenis','jenis.id','=','setoran.jenis_id')->when($sc,fn($q)=>$q->where('users.rw',$sc))->latest('setoran.id')->limit(10)->get(['setoran.*','users.nama','jenis.nama as jenis']);
        return view('staff.dashboard',compact('users','balance','pending','recent'));
    }
    public function setoranForm(Request $r) {
        $sc=$this->scope($r);
        $warga=User::where('role','warga')->when($sc,fn($q)=>$q->where('rw',$sc))->orderBy('nama')->get(['id','nama','rt','rw']);
        $jenis=DB::table('jenis')->orderBy('nama')->get();
        return view('staff.setoran',compact('warga','jenis'));
    }
    public function storeSetoran(Request $r) {
        $d=$r->validate(['warga'=>'required|integer|exists:users,id','jenis'=>'required|integer|exists:jenis,id','kg'=>'required|numeric|min:0.01|max:1000']);
        $sc=$this->scope($r);
        $receipt = DB::transaction(function() use($d,$r,$sc){
            $w=User::where('id',$d['warga'])->where('role','warga')->when($sc,fn($q)=>$q->where('rw',$sc))->lockForUpdate()->firstOrFail();
            $j=DB::table('jenis')->where('id',$d['jenis'])->lockForUpdate()->first();
            abort_unless($j, 422, 'Jenis sampah tidak ditemukan.');
            $saldoSebelum=(int)$w->saldo; $poinSebelum=(int)$w->poin;
            $rp=(int)round($d['kg']*$j->harga_kg); $pt=(int)round($d['kg']*$j->poin_kg);
            $setoranId=DB::table('setoran')->insertGetId(['user_id'=>$w->id,'jenis_id'=>$j->id,'kg'=>$d['kg'],'rupiah'=>$rp,'poin'=>$pt,'petugas_id'=>$r->user()->id,'dibuat'=>now()]);
            $w->increment('saldo',$rp); $w->increment('poin',$pt); $w->refresh();
            $after=['id'=>$setoranId,'nama'=>$w->nama,'jenis'=>$j->nama,'kg'=>(float)$d['kg'],'rupiah'=>$rp,'poin'=>$pt,'saldo'=>$w->saldo,'dibuat'=>now()->format('d-m-Y H:i')];
            $this->writeAudit($r,'setoran.dicatat','setoran',$setoranId,$w->id,
                ['saldo'=>$saldoSebelum,'poin'=>$poinSebelum],
                ['saldo'=>$w->saldo,'poin'=>$w->poin,'kg'=>(float)$d['kg'],'rupiah'=>$rp,'poin_setoran'=>$pt,'jenis'=>$j->nama]);
            return $after;
        });
        return back()->with('success','Setoran berhasil dicatat.')->with('setoran_receipt',$receipt);
    }
    public function requestWithdrawal(Request $r) {
        $d=$r->validate(['jumlah'=>'required|integer|min:1|max:100000000']);
        DB::transaction(function()use($r,$d){
            $u=User::whereKey($r->user()->id)->lockForUpdate()->firstOrFail();
            $pending=DB::table('penarikan')->where('user_id',$u->id)->where('status','menunggu')->sum('jumlah');
            if($d['jumlah']>$u->saldo-$pending) throw ValidationException::withMessages(['jumlah'=>'Saldo tersedia tidak mencukupi.']);
            $id=DB::table('penarikan')->insertGetId(['user_id'=>$u->id,'jumlah'=>$d['jumlah'],'status'=>'menunggu','dibuat'=>now()]);
            $this->writeAudit($r,'penarikan.diajukan','penarikan',$id,$u->id,null,['jumlah'=>(int)$d['jumlah'],'status'=>'menunggu']);
        });
        return back()->with('success','Pengajuan penarikan berhasil dikirim.');
    }
    public function withdrawals(Request $r) {
        $sc=$this->scope($r);
        $rows=DB::table('penarikan')->join('users','users.id','=','penarikan.user_id')->leftJoin('users as p','p.id','=','penarikan.diproses_oleh')->when($sc,fn($q)=>$q->where('users.rw',$sc))->orderByRaw("penarikan.status='menunggu' DESC")->orderByDesc('penarikan.id')->limit(100)->get(['penarikan.*','users.nama','users.rt','users.rw','users.saldo','p.nama as pemroses']);
        return view('staff.withdrawals',compact('rows'));
    }
    public function processWithdrawal(Request $r,int $id) {
        $d=$r->validate(['aksi'=>'required|in:setuju,tolak']);
        DB::transaction(function()use($r,$id,$d){
            $sc=$this->scope($r);
            $p=DB::table('penarikan')->where('id',$id)->lockForUpdate()->first();
            abort_unless($p && $p->status==='menunggu',404);
            $u=User::whereKey($p->user_id)->when($sc,fn($q)=>$q->where('rw',$sc))->lockForUpdate()->firstOrFail();
            $saldoSebelum=(int)$u->saldo;
            if($d['aksi']==='setuju'){
                if($u->saldo<$p->jumlah) throw ValidationException::withMessages(['aksi'=>'Saldo warga tidak mencukupi.']);
                $u->decrement('saldo',$p->jumlah);
                $status='disetujui';
            } else $status='ditolak';
            DB::table('penarikan')->where('id',$id)->where('status','menunggu')->update(['status'=>$status,'diproses'=>now(),'diproses_oleh'=>$r->user()->id]);
            $this->writeAudit($r,'penarikan.'.$status,'penarikan',$id,$u->id,
                ['jumlah'=>(int)$p->jumlah,'status'=>'menunggu','saldo'=>$saldoSebelum],
                ['jumlah'=>(int)$p->jumlah,'status'=>$status,'saldo'=>$u->fresh()->saldo]);
        });
        return back()->with('success','Status pengajuan berhasil diperbarui.');
    }
    public function requestPickup(Request $r) {
        $d=$r->validate(['pesan'=>'required|string|min:5|max:200']);
        DB::transaction(function () use ($r, $d) {
            $id=DB::table('ajuan_jemput')->insertGetId(['user_id'=>$r->user()->id,'pesan'=>$d['pesan'],'status'=>'baru','dibuat'=>now()]);
            $this->writeAudit($r,'penjemputan.diajukan','ajuan_jemput',$id,$r->user()->id,null,['pesan'=>$d['pesan'],'status'=>'baru']);
        });
        return back()->with('success','Permintaan penjemputan dikirim.');
    }
    public function schedules(Request $r) {
        $sc=$this->scope($r);
        $schedules=DB::table('jadwal')->whereDate('tanggal','>=',today())->when($sc,fn($q)=>$q->where('rw',$sc))->orderBy('tanggal')->get();
        $pickups=DB::table('ajuan_jemput')->join('users','users.id','=','ajuan_jemput.user_id')->when($sc,fn($q)=>$q->where('users.rw',$sc))->orderByRaw("ajuan_jemput.status='baru' DESC")->orderByDesc('ajuan_jemput.id')->limit(100)->get(['ajuan_jemput.*','users.nama','users.rt','users.rw','users.no_wa']);
        return view('staff.schedules',compact('sc','schedules','pickups'));
    }
    public function storeSchedule(Request $r) {
        $d=$r->validate(['rw'=>$r->user()->role==='admin'?'required|integer|min:1|max:999':'nullable|integer|min:1|max:999','tanggal'=>'required|date|after_or_equal:today','jam'=>'nullable|string|max:20','lokasi'=>'required|string|max:100']);
        $rw=$this->scope($r) ?: str_pad((string)$d['rw'],3,'0',STR_PAD_LEFT);
        $id=DB::table('jadwal')->insertGetId(['rw'=>$rw,'tanggal'=>$d['tanggal'],'jam'=>$d['jam']??null,'lokasi'=>$d['lokasi']]);
        $this->writeAudit($r,'jadwal.dibuat','jadwal',$id,null,null,['rw'=>$rw,'tanggal'=>$d['tanggal'],'jam'=>$d['jam']??null,'lokasi'=>$d['lokasi']]);
        return back()->with('success','Jadwal berhasil ditambahkan.');
    }
    public function processPickup(Request $r,int $id) {
        $d=$r->validate(['status'=>'required|in:dikonfirmasi,ditolak']);
        $sc=$this->scope($r);
        $updated=DB::transaction(function () use ($r,$id,$d,$sc) {
            $pickup=DB::table('ajuan_jemput')->where('id',$id)->where('status','baru')->lockForUpdate()->first();
            if (!$pickup) return false;
            $warga=User::whereKey($pickup->user_id)->where('role','warga')->when($sc,fn($q)=>$q->where('rw',$sc))->exists();
            if (!$warga) return false;
            DB::table('ajuan_jemput')->where('id',$id)->update(['status'=>$d['status']]);
            $this->writeAudit($r,'penjemputan.'.$d['status'],'ajuan_jemput',$id,$pickup->user_id,['status'=>'baru'],['status'=>$d['status']]);
            return true;
        });
        return back()->with($updated?'success':'error',$updated?'Ajuan diperbarui.':'Ajuan tidak ditemukan atau sudah diproses.');
    }
    private function reportData(Request $r, string $month): array {
        $sc=$this->scope($r);
        $query=DB::table('setoran')
            ->join('jenis','jenis.id','=','setoran.jenis_id')
            ->join('users','users.id','=','setoran.user_id')
            ->whereBetween('setoran.dibuat',[
                Carbon::createFromFormat('Y-m',$month)->startOfMonth(),
                Carbon::createFromFormat('Y-m',$month)->endOfMonth()
            ])
            ->when($sc,fn($q)=>$q->where('users.rw',$sc));

        $rows=(clone $query)->select(
            'jenis.id','jenis.nama','jenis.kategori',
            DB::raw('SUM(setoran.kg) as kg'),
            DB::raw('SUM(setoran.rupiah) as rupiah'),
            DB::raw('SUM(setoran.poin) as poin'),
            DB::raw('COUNT(setoran.id) as transaksi')
        )->groupBy('jenis.id','jenis.nama','jenis.kategori')
         ->orderByDesc('kg')->get();

        $summary=(clone $query)->selectRaw(
            'COALESCE(SUM(setoran.kg),0) as kg, COALESCE(SUM(setoran.rupiah),0) as rupiah, COALESCE(SUM(setoran.poin),0) as poin, COUNT(setoran.id) as transaksi'
        )->first();

        $byRw=$r->user()->role==='admin'
            ? (clone $query)->select('users.rw')
                ->selectRaw('SUM(setoran.kg) as kg, SUM(setoran.rupiah) as rupiah, COUNT(setoran.id) as transaksi')
                ->groupBy('users.rw')->orderBy('users.rw')->get()
            : collect();

        return compact('rows','summary','byRw','sc');
    }

    public function report(Request $r) {
        $month=$r->validate(['bulan'=>'nullable|date_format:Y-m'])['bulan']??now()->format('Y-m');
        return view('staff.report',['month'=>$month]+$this->reportData($r,$month));
    }

    public function exportReport(Request $r) {
        $month=$r->validate(['bulan'=>'required|date_format:Y-m'])['bulan'];
        $data=$this->reportData($r,$month);
        $rows=$data['rows'];
        $summary=$data['summary'];
        $byRw=$data['byRw'];
        $role=$r->user()->role;
        $filename='laporan-bank-sampah-'.$month.($data['sc']?'-rw-'.$data['sc']:'').'.csv';

        return response()->streamDownload(function() use($rows,$summary,$byRw,$role,$month) {
            $out=fopen('php://output','w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out,['LAPORAN BULANAN BANK SAMPAH DESA BOJONGKULUR']);
            fputcsv($out,['Periode',$month]);
            fputcsv($out,['Jenis Sampah','Kategori','Berat (kg)','Nilai (Rp)','Poin','Transaksi']);
            foreach($rows as $row) fputcsv($out,[$row->nama,$row->kategori,$row->kg,$row->rupiah,$row->poin,$row->transaksi]);
            fputcsv($out,['TOTAL','',$summary->kg,$summary->rupiah,$summary->poin,$summary->transaksi]);
            if($role==='admin') {
                fputcsv($out,[]);
                fputcsv($out,['Rekap per RW','Berat (kg)','Nilai (Rp)','Transaksi']);
                foreach($byRw as $row) fputcsv($out,['RW '.$row->rw,$row->kg,$row->rupiah,$row->transaksi]);
            }
            fclose($out);
        },$filename,['Content-Type'=>'text/csv; charset=UTF-8']);
    }
    public function audit(Request $r) {
        $sc=$this->scope($r);
        $rows=DB::table('audit_log')->leftJoin('users as actor','actor.id','=','audit_log.actor_id')
            ->leftJoin('users as subject','subject.id','=','audit_log.subject_user_id')
            ->when($sc,fn($q)=>$q->where(function($q) use($sc,$r){
                $q->where('audit_log.actor_id',$r->user()->id)->orWhere('subject.rw',$sc);
            }))
            ->orderByDesc('audit_log.id')->limit(200)
            ->get(['audit_log.*','actor.nama as actor_name','subject.nama as subject_name']);
        return view('staff.audit',compact('rows'));
    }

    public function prices(){ return view('staff.prices',['items'=>DB::table('jenis')->orderBy('nama')->get()]); }
    public function savePrice(Request $r) {
        $d=$r->validate(['id'=>'nullable|integer|exists:jenis,id','nama'=>'required_without:id|string|max:40','kategori'=>'required|in:anorganik,residu','harga_kg'=>'required|integer|min:0|max:1000000','poin_kg'=>'required|integer|min:0|max:1000000']);
        DB::transaction(function () use ($r,$d) {
            $changes=collect($d)->only(['harga_kg','poin_kg'])->all();
            if (!empty($d['id'])) {
                $before=DB::table('jenis')->where('id',$d['id'])->lockForUpdate()->firstOrFail();
                DB::table('jenis')->where('id',$d['id'])->update($changes);
                $this->writeAudit($r,'harga.diubah','jenis',(int)$d['id'],null,['nama'=>$before->nama,'harga_kg'=>$before->harga_kg,'poin_kg'=>$before->poin_kg],$changes);
                return;
            }
            $data=collect($d)->only(['nama','kategori','harga_kg','poin_kg'])->all();
            $id=DB::table('jenis')->insertGetId($data);
            $this->writeAudit($r,'jenis.ditambahkan','jenis',$id,null,null,$data);
        });
        return back()->with('success','Master jenis sampah diperbarui.');
    }
    public function announcements(){ return view('staff.announcements',['items'=>DB::table('pengumuman')->latest('id')->limit(30)->get()]); }
    public function saveAnnouncement(Request $r) {
        $d=$r->validate(['judul'=>'required|string|max:80','isi'=>'required|string|max:500']);
        DB::transaction(function () use ($r,$d) {
            $id=DB::table('pengumuman')->insertGetId($d+['dibuat'=>now()]);
            $this->writeAudit($r,'pengumuman.diterbitkan','pengumuman',$id,null,null,$d);
        });
        return back()->with('success','Pengumuman diterbitkan.');
    }
    
public function ranking()
{
    $ranking = DB::table('users')
        ->leftJoin('setoran', 'setoran.user_id', '=', 'users.id')
        ->where('users.role', 'warga')
        ->groupBy('users.id', 'users.nama', 'users.rt', 'users.rw')
        ->select(
            'users.id',
            'users.nama',
            'users.rt',
            'users.rw'
        )
        ->selectRaw('
            COALESCE(SUM(setoran.poin), 0) as total_poin,
            COALESCE(SUM(setoran.kg), 0) as total_kg,
            COUNT(setoran.id) as total_transaksi
        ')
        ->orderByDesc('total_poin')
        ->orderByDesc('total_kg')
        ->limit(50)
        ->get();

    $rtRanking = DB::table('setoran')
        ->join('users', 'users.id', '=', 'setoran.user_id')
        ->where('users.role', 'warga')
        ->whereBetween('setoran.dibuat', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ])
        ->groupBy('users.rw', 'users.rt')
        ->select('users.rw', 'users.rt')
        ->selectRaw('SUM(setoran.kg) as total_kg')
        ->orderByDesc('total_kg')
        ->limit(20)
        ->get();

    return view('ranking', compact('ranking', 'rtRanking'));
}

    public function settings(Request $r){ return view('settings',['u'=>$r->user()]); }
    public function updateProfile(Request $r) {
        $d=$r->validate(['nama'=>'required|string|max:60','no_wa'=>'nullable|string|max:20','warna'=>'required|regex:/^#[0-9a-fA-F]{6}$/','tema'=>'required|in:terang,gelap']);
        DB::transaction(function () use ($r,$d) {
            $user=User::whereKey($r->user()->id)->lockForUpdate()->firstOrFail();
            $before=$user->only(['nama','no_wa','warna','tema']);
            $user->update($d);
            $this->writeAudit($r,'profil.diubah','user',$user->id,$user->id,$before,$d);
        });
        return back()->with('success','Profil diperbarui.');
    }
    public function updatePassword(Request $r) {
        $d=$r->validate(['lama'=>'required|string','baru'=>'required|string|min:8|confirmed']);
        if(!Hash::check($d['lama'],$r->user()->password)) throw ValidationException::withMessages(['lama'=>'Password lama salah.']);
        $r->user()->update(['password'=>Hash::make($d['baru']),'password_changed_at'=>now()]);
        $this->writeAudit($r,'password.diubah','user',$r->user()->id,$r->user()->id,null,['password_changed'=>true]);
        $r->session()->regenerate(); return back()->with('success','Password berhasil diganti.');
    }
        public function toggleTheme(Request $r) {
        $u=$r->user();
        $u->update(['tema'=>$u->tema==='gelap'?'terang':'gelap']);
        return back();
    }
}

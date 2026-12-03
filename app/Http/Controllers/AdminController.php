<?php
namespace App\Http\Controllers;
use App\Models\Candidate;
use App\Models\Voter;
use App\Models\Vote;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class AdminController extends Controller {
 public function dashboard(){
  $total=Voter::count(); $sudah=Voter::where('status_memilih',1)->count();
  $setting=Setting::query()->firstOrCreate([],['status_pemilihan'=>'ditutup']);
  $candidateCount=Candidate::count();
  return view('admin.dashboard',compact('total','sudah','setting','candidateCount'));
 }
 public function index(){ $candidates=Candidate::withCount('votes')->orderBy('nomor_urut')->get(); return view('admin.candidates',compact('candidates')); }
 public function create(){ return view('admin.candidate-form',['candidate'=>new Candidate]); }
 public function store(Request $r){ return $this->saveCandidate($r,new Candidate); }
 public function show(Candidate $candidate){ return redirect()->route('admin.kandidat.index'); }
 public function edit(Candidate $candidate){ return view('admin.candidate-form',compact('candidate')); }
 public function update(Request $r,Candidate $candidate){ return $this->saveCandidate($r,$candidate); }
 private function saveCandidate(Request $r,Candidate $candidate){
  $data=$r->validate(['nomor_urut'=>'required|integer|min:1','nama'=>'required|string|max:100','kelas'=>'nullable|string|max:30','visi'=>'required|string','misi'=>'required|string','foto'=>'nullable|image|max:2048']);
  if($r->hasFile('foto')) { if($candidate->foto) Storage::disk('public')->delete($candidate->foto); $data['foto']=$r->file('foto')->store('kandidat','public'); }
  $candidate->fill($data)->save(); return redirect()->route('admin.kandidat.index')->with('success','Data kandidat tersimpan.');
 }
 public function destroy(Candidate $candidate){ if($candidate->foto) Storage::disk('public')->delete($candidate->foto); $candidate->delete(); return back()->with('success','Kandidat dihapus.'); }
 public function voters(){ $voters=Voter::orderBy('nama')->get(); return view('admin.voters',compact('voters')); }
 public function editVoter(Voter $voter){ return view('admin.voter-form',compact('voter')); }
 public function updateVoter(Request $r,Voter $voter){
  $data=$r->validate([
   'nama'=>'required|string|max:100',
   'kelas'=>'required|string|max:30',
   'rfid_uid'=>['nullable','string','max:100',Rule::unique('voters','rfid_uid')->ignore($voter->id)],
  ],[
   'rfid_uid.unique'=>'UID RFID sudah digunakan oleh pemilih lain.',
  ]);
  $voter->update($data);
  return redirect()->route('admin.voters')->with('success','Data pemilih berhasil diperbarui.');
 }
 public function storeVoter(Request $r){
  $d=$r->validate(['nama'=>'required|string|max:100','kelas'=>'required|string|max:30','rfid_uid'=>'nullable|string|max:100|unique:voters,rfid_uid']);
  $d['token']=strtoupper(Str::random(8)); Voter::create($d); return back()->with('success','Pemilih ditambahkan. Token dibuat otomatis.');
 }
 public function regenerateToken(Voter $voter){ $voter->update(['token'=>strtoupper(Str::random(8))]); return back()->with('success','Token baru berhasil dibuat.'); }
 public function toggleElection(Request $r){
  $data=$r->validate(['status_pemilihan'=>'required|in:dibuka,ditutup']);
  $setting=Setting::query()->firstOrCreate([],['status_pemilihan'=>'ditutup']);
  $setting->update($data);
  return back()->with('success','Status pemilihan berhasil '.($data['status_pemilihan']==='dibuka'?'dibuka.':'ditutup.'));
 }
 public function results(){
  $setting=Setting::query()->firstOrCreate([],['status_pemilihan'=>'ditutup']);
  abort_if($setting->status_pemilihan!=='ditutup',403,'Quick count hanya tersedia setelah pemilihan ditutup.');
  $results=Candidate::withCount('votes')->orderByDesc('votes_count')->orderBy('nomor_urut')->get();
  $total=Vote::count();
  $totalVoters=Voter::count();
  $leaders=$results->where('votes_count',$results->max('votes_count'));
  $winner=$total>0 && $leaders->count()===1 ? $leaders->first() : null;
  $isTie=$total>0 && $leaders->count()>1;
  return view('admin.results',compact('results','total','totalVoters','winner','isTie'));
 }
}

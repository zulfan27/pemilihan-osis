<?php
namespace App\Http\Controllers;
use App\Models\Candidate;
use App\Models\Voter;
use App\Models\Vote;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
class VoterController extends Controller {
 public function index(){
  abort_if(!$this->electionIsOpen(),403,'Pemilihan sedang ditutup.');
  $voter=Voter::findOrFail(session('voter_id'));
  abort_if($voter->status_memilih,403,'Hak pilih sudah digunakan.');
  $candidates=Candidate::orderBy('nomor_urut')->get();
  return view('voter.ballot',compact('voter','candidates'));
 }
 public function vote(Request $r,Candidate $candidate){
  $r->validate(['confirm'=>'accepted']);
  try {
   DB::transaction(function() use($candidate) {
    $voter=Voter::whereKey(session('voter_id'))->lockForUpdate()->firstOrFail();
    abort_if(!$this->electionIsOpen(),403,'Pemilihan sudah ditutup.');
    if($voter->status_memilih || Vote::where('voter_id',$voter->id)->exists()) abort(403,'Anda sudah memilih.');
    Vote::create(['voter_id'=>$voter->id,'candidate_id'=>$candidate->id,'created_at'=>now()]);
    $voter->update(['status_memilih'=>1]);
   });
  } catch(QueryException $e){ return back()->withErrors(['vote'=>'Suara tidak dapat disimpan. Hak pilih mungkin sudah digunakan.']); }
  session()->forget('voter_id'); session()->forget('role');
  return redirect()->route('login')->with('success','Terima kasih. Suara Anda berhasil direkam.');
 }
 private function electionIsOpen(): bool {
  return Setting::query()->firstOrCreate([],['status_pemilihan'=>'ditutup'])->status_pemilihan==='dibuka';
 }
}

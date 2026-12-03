<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Candidate extends Model {
 protected $fillable = ['nomor_urut','nama','kelas','foto','visi','misi'];
 public function votes(){ return $this->hasMany(Vote::class); }
}

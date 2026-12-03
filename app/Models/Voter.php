<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Voter extends Model {
 protected $fillable = ['nama','kelas','token','rfid_uid','status_memilih'];
 protected $casts = ['status_memilih'=>'boolean'];
 public function vote(){ return $this->hasOne(Vote::class); }
}

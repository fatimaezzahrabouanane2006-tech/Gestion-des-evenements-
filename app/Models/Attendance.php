<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['registration_id','recorded_by','status','check_in_at'];
    protected $casts = ['check_in_at' => 'datetime'];
    public function registration() { return $this->belongsTo(Registration::class); }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = ['user_id','event_id','registration_date','status','qr_code_token'];
    public function user() { return $this->belongsTo(User::class); }
    public function event() { return $this->belongsTo(Event::class); }
    public function attendance() { return $this->hasOne(Attendance::class); }
}

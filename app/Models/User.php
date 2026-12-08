<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name','email','phone','password','profile_image','is_active','role','email_verified_at'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean']; }

    public function hasRole(string $r): bool { return $this->role === $r; }
    public function scopeRole($q, string $r) { return $q->where('role', $r); }
    public function events() { return $this->hasMany(Event::class, 'organizer_id'); }
    public function registrations() { return $this->hasMany(Registration::class); }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['organizer_id','venue_id','category_id','title','description','image','start_date','start_time','end_time','registration_deadline','capacity','status'];
    protected $casts = ['start_date' => 'date', 'registration_deadline' => 'date'];

    public function organizer() { return $this->belongsTo(User::class, 'organizer_id'); }
    public function venue() { return $this->belongsTo(Venue::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function registrations() { return $this->hasMany(Registration::class); }
    public function scopePublished($q) { return $q->where('status', 'published'); }
    public function taken(): int { return $this->registrations()->whereIn('status', ['pending','validated'])->count(); }
    public function remaining(): int { return max(0, $this->capacity - $this->taken()); }
    public function isOpen(): bool { return $this->status === 'published' && !$this->registration_deadline->isPast() && $this->remaining() > 0; }
    public function getImageUrlAttribute() { return $this->image ? asset('storage/'.$this->image) : null; }
}

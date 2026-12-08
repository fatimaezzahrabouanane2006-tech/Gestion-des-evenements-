<?php
namespace App\Policies;
use App\Models\{Event, User};

class EventPolicy
{
    public function update(User $u, Event $e): bool { return $u->role === 'admin' || ($u->role === 'organizer' && $e->organizer_id === $u->id); }
    public function delete(User $u, Event $e): bool { return $this->update($u, $e); }
}

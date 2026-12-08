<?php
namespace App\Http\Controllers;
use App\Models\{User, Venue, Category};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function users(Request $r)
{
    $users = User::when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
        ->orderBy('name')->paginate(12)->withQueryString();
    return view('admin.users', compact('users'));
}
    public function updateUser(Request $r, User $user)
    {
        $d = $r->validate(['role' => ['required', Rule::in(['admin', 'organizer', 'participant'])], 'is_active' => 'required|boolean']);
        $lastAdmin = $user->hasRole('admin') && User::role('admin')->where('is_active', true)->count() <= 1;
        if ($lastAdmin && ($d['role'] !== 'admin' || !$d['is_active'])) return back()->withErrors(['role' => 'Impossible de rétrograder ou désactiver le dernier administrateur actif.']);
        $user->update(['is_active' => $d['is_active'], 'role' => $d['role']]);
        return back()->with('ok', 'Utilisateur mis à jour.');
    }

    public function venues() { return view('admin.lookup', ['title' => 'Lieux', 'key' => 'venues', 'items' => Venue::withCount('events')->get(), 'fields' => ['name' => 'Nom', 'address' => 'Adresse', 'city' => 'Ville', 'capacity' => 'Capacité']]); }
    public function categories() { return view('admin.lookup', ['title' => 'Catégories', 'key' => 'categories', 'items' => Category::withCount('events')->get(), 'fields' => ['name' => 'Nom', 'description' => 'Description']]); }

    public function storeVenues(Request $r) { Venue::create($r->validate(['name' => 'required|max:120', 'address' => 'required', 'city' => 'required', 'capacity' => 'required|integer|min:1'])); return back()->with('ok', 'Lieu ajouté.'); }
    public function storeCategories(Request $r) { Category::create($r->validate(['name' => 'required|max:80|unique:categories', 'description' => 'nullable'])); return back()->with('ok', 'Catégorie ajoutée.'); }

    public function destroyVenues($id) { $v = Venue::withCount('events')->findOrFail($id); if ($v->events_count) return back()->withErrors(['x' => 'Ce lieu est utilisé par des événements.']); $v->delete(); return back()->with('ok', 'Lieu supprimé.'); }
    public function destroyCategories($id) { $c = Category::withCount('events')->findOrFail($id); if ($c->events_count) return back()->withErrors(['x' => 'Cette catégorie est utilisée.']); $c->delete(); return back()->with('ok', 'Catégorie supprimée.'); }
}

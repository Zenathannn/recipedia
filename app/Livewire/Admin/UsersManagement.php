<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class UsersManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = 'all';

    public function toggleActive($userId)
    {
        $user = User::findOrFail($userId);

        // Jangan nonaktifkan diri sendiri
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menonaktifkan akun sendiri!');
            return;
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('success', 'User "' . $user->name . '" telah ' . $status);
    }

    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);

        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun sendiri!');
            return;
        }

        // Jangan hapus admin lain (opsional)
        if ($user->isAdmin()) {
            session()->flash('error', 'Tidak dapat menghapus admin!');
            return;
        }

        $user->delete();
        session()->flash('success', 'User berhasil dihapus!');
    }

    public function render()
    {
        $users = User::when($this->roleFilter !== 'all', function ($query) {
            $query->whereHas('role', fn($q) => $q->where('slug', $this->roleFilter));
        })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->with('role')
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => User::count(),
            'admin' => User::whereHas('role', fn($q) => $q->where('slug', 'admin'))->count(),
            'user' => User::whereHas('role', fn($q) => $q->where('slug', 'user'))->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('livewire.admin.users-management', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }
}

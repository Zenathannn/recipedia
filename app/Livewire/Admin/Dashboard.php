<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use App\Models\Recipe;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')] // Layout khusus admin
class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_users' => User::count(),
            'total_recipes' => Recipe::count(),
            'pending_recipes' => Recipe::where('status', 'pending')->count(),
            'approved_recipes' => Recipe::where('status', 'approved')->count(),
            'rejected_recipes' => Recipe::where('status', 'rejected')->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'today_users' => User::whereDate('created_at', today())->count(),
            'today_recipes' => Recipe::whereDate('created_at', today())->count(),
        ];

        // Recent pending recipes
        $recentPending = Recipe::where('status', 'pending')
            ->with('user', 'category')
            ->latest()
            ->take(5)
            ->get();

        // Recent users
        $recentUsers = User::with('role')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.admin.dashboard', [
            'stats' => $stats,
            'recentPending' => $recentPending,
            'recentUsers' => $recentUsers,
        ]);
    }
}

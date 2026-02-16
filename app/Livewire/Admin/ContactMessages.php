<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ContactMessages extends Component
{
    use WithPagination;

    public $filter = 'unread';
    public $selectedMessage = null;
    public $showModal = false;

    public function openMessage($messageId)
    {
        $message = ContactMessage::findOrFail($messageId);
        $message->markAsRead();

        $this->selectedMessage = $message;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedMessage = null;
    }

    public function deleteMessage($messageId)
    {
        ContactMessage::findOrFail($messageId)->delete();
        session()->flash('success', 'Pesan berhasil dihapus!');
    }

    public function render()
    {
        $messages = ContactMessage::when($this->filter === 'unread', function ($query) {
            $query->where('is_read', false);
        })
            ->when($this->filter === 'read', function ($query) {
                $query->where('is_read', true);
            })
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => ContactMessage::count(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'read' => ContactMessage::where('is_read', true)->count(),
        ];

        return view('livewire.admin.contact-messages', [
            'messages' => $messages,
            'stats' => $stats,
        ]);
    }
}

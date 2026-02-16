<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class ContactPage extends Component
{
    public $name = '';
    public $email = '';
    public $subject = '';
    public $message = '';
    public $rating = 5;

    public function mount()
    {
        if (Auth::check()) {
            $this->name = Auth::user()->name;
            $this->email = Auth::user()->email;
        }
    }

    public function submit()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        ContactMessage::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        $this->reset(['subject', 'message']);
        session()->flash('success', 'Pesan berhasil dikirim! Terima kasih atas feedback Anda.');
    }

    public function render()
    {
        return view('livewire.contact-page');
    }
}

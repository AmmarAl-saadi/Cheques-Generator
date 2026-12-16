<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewUserRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        $approveUrl = route('admin.users.index');

        return $this->subject('New User Registered - Action Required')
                    ->html("
                        <h2>New User Registration</h2>
                        <p>A new user has registered on the Cheque Management System:</p>
                        <ul>
                            <li><strong>Name:</strong> {$this->user->name}</li>
                            <li><strong>Email:</strong> {$this->user->email}</li>
                            <li><strong>Phone:</strong> {$this->user->phone}</li>
                        </ul>
                        <p>To approve or reject this user account, please visit the admin user management panel:</p>
                        <p><a href='{$approveUrl}' style='display:inline-block; padding: 10px 20px; background-color:#0066ff; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;'>Go to User Management</a></p>
                    ");
    }
}

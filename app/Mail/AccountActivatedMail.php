<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountActivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        $loginUrl = route('login');

        return $this->subject('Your Account Has Been Activated')
                    ->html("
                        <h2>Account Activated</h2>
                        <p>Hello {$this->user->name},</p>
                        <p>We are pleased to inform you that your account on the Cheque Management System has been approved and activated by the administrator.</p>
                        <p>You can now log in to the website using your credentials:</p>
                        <p><a href='{$loginUrl}' style='display:inline-block; padding: 10px 20px; background-color:#10b981; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;'>Log In to Your Account</a></p>
                        <br>
                        <p>Best Regards,</p>
                        <p>Cheques Generator Team</p>
                    ");
    }
}

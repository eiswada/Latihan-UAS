<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginNotification extends Notification
{
    use Queueable;

    public function __construct(
        public $user,
        public string $ipAddress = '127.0.0.1'
    ) {}

    public function via(object $notifiable): array
    {
        // BUG: 'database' channel requires `notifications` table, and 'mail' may fail if MAIL_MAILER is misconfigured
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Notifikasi Login Baru - Perpustakaan')
            // BUG: $this->user->username does not exist (should be $this->user->name)
            ->greeting('Halo, ' . $this->user->username . '!')
            ->line('Akun dengan level (' . $this->user->level . ') baru saja login.')
            ->line('IP Address: ' . $this->ipAddress)
            ->action('Buka Aplikasi', url('/book'))
            ->line('Jika ini bukan Anda, segera ganti password.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Login berhasil sebagai ' . $this->user->level,
            'ip'      => $this->ipAddress,
        ];
    }
}

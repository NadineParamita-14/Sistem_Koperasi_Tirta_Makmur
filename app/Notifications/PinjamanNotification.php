<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PinjamanNotification extends Notification
{
    use Queueable;

    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['database']; // Menggunakan channel database
    }

    public function toDatabase($notifiable)
    {
        // Data yang akan disimpan ke kolom 'data' di tabel notifications
        return [
            'title'   => $this->data['title'],
            'message' => $this->data['message'],
            'status'  => $this->data['status'],
            'loan_id' => $this->data['loan_id'] ?? null,
        ];
    }
}
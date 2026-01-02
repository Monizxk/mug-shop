<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $statusNames = [
            'pending' => 'В очікуванні',
            'processing' => 'В обробці',
            'shipped' => 'Відправлено',
            'delivered' => 'Доставлено',
            'cancelled' => 'Скасовано',
        ];

        return (new MailMessage)
            ->subject('Оновлення статусу замовлення ' . $this->order->order_number)
            ->greeting('Вітаємо, ' . $this->order->customer_name . '!')
            ->line('Статус вашого замовлення ' . $this->order->order_number . ' змінився.')
            ->line('Новий статус: **' . ($statusNames[$this->order->status] ?? $this->order->status) . '**')
            ->action('Переглянути замовлення', route('my-orders.show', $this->order->order_number))
            ->line('Дякуємо за покупку!');
    }
}

<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class PostCommented extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    public function __construct(
        public Comment $comment
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Novo comentário no seu post')
            ->greeting("Olá, {$notifiable->name}!")
            ->line("{$this->comment->user->name} comentou no seu post \"{$this->comment->post->title}\".")
            ->action('Ver comentário', route('posts.show', $this->comment->post_id))
            ->line('Obrigado por usar nossa plataforma!');
    }

    public function toDatabase($notifiable): array
    {
        return $this->payload();
    }

    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->payload());
    }

    private function payload(): array
    {
        return [
            'message' => "{$this->comment->user->name} comentou no seu post \"{$this->comment->post->title}\"",
            'comment' => [
                'id' => $this->comment->id,
                'title' => $this->comment->title,
                'content' => $this->comment->content,
                'user' => [
                    'id' => $this->comment->user->id,
                    'name' => $this->comment->user->name,
                ],
                'post' => [
                    'id' => $this->comment->post->id,
                    'title' => $this->comment->post->title,
                    'user' => [
                        'id' => $this->comment->post->user->id,
                    ],
                ],
            ],
        ];
    }
}
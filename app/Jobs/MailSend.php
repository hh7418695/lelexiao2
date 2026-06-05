<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class MailSend implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 30;

    public function __construct(
        private readonly string $to,
        private readonly string $title,
        private readonly string $content,
    ) {}

    public function handle(): void
    {
        $mailConfig = [
            'driver' => lelexiao_config_get('driver', 'smtp'),
            'host' => lelexiao_config_get('host', ''),
            'port' => lelexiao_config_get('port', '465'),
            'username' => lelexiao_config_get('username', ''),
            'from' => [
                'address' => lelexiao_config_get('from_address', ''),
                'name' => lelexiao_config_get('from_name', '乐消宝'),
            ],
            'password' => lelexiao_config_get('password', ''),
            'encryption' => lelexiao_config_get('encryption', ''),
        ];

        config(['mail.mailers.smtp' => array_merge(config('mail.mailers.smtp'), $mailConfig)]);

        Mail::send(['html' => 'email.mail'], ['body' => $this->content], function ($message) {
            $message->to($this->to)->subject($this->title);
        });
    }
}

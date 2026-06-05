<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Mail;

class EmailTest extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';
    protected static ?string $navigationGroup = '配置';
    protected static ?string $title = '邮件测试';
    protected static string $view = 'filament.pages.email-test';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'to' => '',
            'title' => '这是一条测试邮件',
            'body' => '这是一条测试邮件的正文内容<br/><br/>测试测试测试',
        ]);
    }

    public function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        return $form->schema([
            TextInput::make('to')->label('收件邮箱')->email()->required(),
            TextInput::make('title')->label('邮件标题')->required(),
            RichEditor::make('body')->label('邮件正文')->required()->columnSpanFull(),
        ])->statePath('data');
    }

    public function send(): void
    {
        $data = $this->form->getState();

        if (! filter_var($data['to'], FILTER_VALIDATE_EMAIL)) {
            Notification::make()->title('请输入有效的邮箱地址')->danger()->send();
            return;
        }

        // 检查 SMTP 是否配置
        $host = lelexiao_config_get('host', '');
        $username = lelexiao_config_get('username', '');
        $password = lelexiao_config_get('password', '');

        if (empty($host) || empty($username) || empty($password)) {
            Notification::make()
                ->title('邮件未配置')
                ->body('请先在「系统设置」→「邮件配置」中填写 SMTP 服务器信息（主机、用户名、密码），再发送测试邮件。')
                ->warning()
                ->persistent()
                ->send();
            return;
        }

        // 同步发送，能直接捕获错误
        try {
            $mailConfig = [
                'driver' => lelexiao_config_get('driver', 'smtp'),
                'host' => $host,
                'port' => lelexiao_config_get('port', '465'),
                'username' => $username,
                'from' => [
                    'address' => lelexiao_config_get('from_address', ''),
                    'name' => lelexiao_config_get('from_name', '乐消宝'),
                ],
                'password' => $password,
                'encryption' => lelexiao_config_get('encryption', ''),
            ];

            config(['mail.mailers.smtp' => array_merge(config('mail.mailers.smtp'), $mailConfig)]);

            Mail::send(['html' => 'email.mail'], ['body' => $data['body']], function ($message) use ($data) {
                $message->to($data['to'])->subject($data['title']);
            });

            Notification::make()
                ->title('测试邮件已发送到 '.$data['to'])
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('发送失败')
                ->body($this->humanizeError($e->getMessage()))
                ->danger()
                ->persistent()
                ->send();
        }
    }

    private function humanizeError(string $msg): string
    {
        return match (true) {
            str_contains($msg, 'Authentication required') => 'SMTP 认证失败，请检查「系统设置」→「邮件配置」中的用户名和密码是否正确。',
            str_contains($msg, 'Connection refused') => '无法连接到 SMTP 服务器，请检查主机地址和端口是否正确。',
            str_contains($msg, 'Connection timed out') => '连接 SMTP 服务器超时，请检查主机地址和端口是否正确。',
            str_contains($msg, 'php_network_getaddresses') => '无法解析 SMTP 主机名，请检查主机地址是否正确。',
            str_contains($msg, 'Certificate') => 'SSL/TLS 证书验证失败，请检查加密方式或尝试关闭 SSL 验证。',
            default => $msg,
        };
    }
}

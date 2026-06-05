<?php

namespace App\Filament\Pages;

use App\Models\BaseModel;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SystemSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?string $navigationGroup = '配置';
    protected static ?string $title = '系统设置';
    protected static string $view = 'filament.pages.system-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'title' => lelexiao_config_get('title', '乐消宝'),
            'img_logo' => lelexiao_config_get('img_logo', ''),
            'text_logo' => lelexiao_config_get('text_logo', '乐消宝'),
            'keywords' => lelexiao_config_get('keywords', ''),
            'description' => lelexiao_config_get('description', ''),
            'template' => lelexiao_config_get('template', 'unicorn'),
            'language' => lelexiao_config_get('language', 'zh_CN'),
            'manage_email' => lelexiao_config_get('manage_email', ''),
            'order_expire_time' => lelexiao_config_get('order_expire_time', 5),
            'is_open_anti_red' => lelexiao_config_get('is_open_anti_red', 0),
            'is_open_img_code' => lelexiao_config_get('is_open_img_code', 0),
            'is_open_search_pwd' => lelexiao_config_get('is_open_search_pwd', 0),
            'is_open_google_translate' => lelexiao_config_get('is_open_google_translate', 0),
            'notice' => lelexiao_config_get('notice', ''),
            'footer' => lelexiao_config_get('footer', ''),
            'is_open_server_jiang' => lelexiao_config_get('is_open_server_jiang', 0),
            'server_jiang_token' => lelexiao_config_get('server_jiang_token', ''),
            'is_open_telegram_push' => lelexiao_config_get('is_open_telegram_push', 0),
            'telegram_bot_token' => lelexiao_config_get('telegram_bot_token', ''),
            'telegram_userid' => lelexiao_config_get('telegram_userid', ''),
            'is_open_bark_push' => lelexiao_config_get('is_open_bark_push', 0),
            'is_open_bark_push_url' => lelexiao_config_get('is_open_bark_push_url', 0),
            'bark_server' => lelexiao_config_get('bark_server', ''),
            'bark_token' => lelexiao_config_get('bark_token', ''),
            'is_open_qywxbot_push' => lelexiao_config_get('is_open_qywxbot_push', 0),
            'qywxbot_key' => lelexiao_config_get('qywxbot_key', ''),
            'driver' => lelexiao_config_get('driver', 'smtp'),
            'host' => lelexiao_config_get('host', ''),
            'port' => lelexiao_config_get('port', '465'),
            'username' => lelexiao_config_get('username', ''),
            'password' => lelexiao_config_get('password', ''),
            'encryption' => lelexiao_config_get('encryption', ''),
            'from_address' => lelexiao_config_get('from_address', ''),
            'from_name' => lelexiao_config_get('from_name', '乐消宝'),
            'geetest_id' => lelexiao_config_get('geetest_id', ''),
            'geetest_key' => lelexiao_config_get('geetest_key', ''),
            'is_open_geetest' => lelexiao_config_get('is_open_geetest', 0),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Tabs::make('Settings')->tabs([
                Tabs\Tab::make('基本设置')->schema([
                    TextInput::make('title')->label('网站标题')->required(),
                    FileUpload::make('img_logo')->label('网站Logo')->image(),
                    TextInput::make('text_logo')->label('文字Logo'),
                    TextInput::make('keywords')->label('网站关键词'),
                    Textarea::make('description')->label('网站描述'),
                    Select::make('template')->label('前台模板')->options(config('lelexiao.templates', ['unicorn' => 'unicorn'])),
                    Select::make('language')->label('语言')->options(config('lelexiao.language', ['zh_CN' => '简体中文'])),
                    TextInput::make('manage_email')->label('管理员邮箱')->email(),
                    TextInput::make('order_expire_time')->label('订单过期(分钟)')->numeric()->default(5),
                    Toggle::make('is_open_anti_red')->label('开启QQ/微信防红'),
                    Toggle::make('is_open_img_code')->label('开启图形验证码'),
                    Toggle::make('is_open_search_pwd')->label('开启查询密码'),
                    Toggle::make('is_open_google_translate')->label('开启谷歌翻译'),
                    RichEditor::make('notice')->label('公告')->columnSpanFull(),
                    Textarea::make('footer')->label('页脚代码')->columnSpanFull(),
                ])->columns(2),

                Tabs\Tab::make('订单推送')->schema([
                    Toggle::make('is_open_server_jiang')->label('开启Server酱推送'),
                    TextInput::make('server_jiang_token')->label('Server酱Token'),
                    Toggle::make('is_open_telegram_push')->label('开启Telegram推送'),
                    TextInput::make('telegram_bot_token')->label('Telegram Bot Token'),
                    TextInput::make('telegram_userid')->label('Telegram User ID'),
                    Toggle::make('is_open_bark_push')->label('开启Bark推送'),
                    Toggle::make('is_open_bark_push_url')->label('Bark推送附带链接'),
                    TextInput::make('bark_server')->label('Bark服务器地址'),
                    TextInput::make('bark_token')->label('Bark Token'),
                    Toggle::make('is_open_qywxbot_push')->label('开启企业微信Bot推送'),
                    TextInput::make('qywxbot_key')->label('企业微信Bot Key'),
                ])->columns(2),

                Tabs\Tab::make('邮件配置')->schema([
                    TextInput::make('driver')->label('驱动')->default('smtp')->required(),
                    TextInput::make('host')->label('SMTP主机'),
                    TextInput::make('port')->label('端口')->default(465),
                    TextInput::make('username')->label('用户名'),
                    TextInput::make('password')->label('密码')->password(),
                    TextInput::make('encryption')->label('加密方式'),
                    TextInput::make('from_address')->label('发件地址')->email(),
                    TextInput::make('from_name')->label('发件名称')->default('乐消宝'),
                ])->columns(2),

                Tabs\Tab::make('极验配置')->schema([
                    TextInput::make('geetest_id')->label('极验ID'),
                    TextInput::make('geetest_key')->label('极验Key'),
                    Toggle::make('is_open_geetest')->label('开启极验')->default(false),
                ])->columns(2),
            ])->columnSpanFull(),
        ])->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            lelexiao_system_config_store($data);

            Notification::make()
                ->title('系统设置已保存')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('保存失败：'.$e->getMessage())
                ->danger()
                ->send();
        }
    }
}

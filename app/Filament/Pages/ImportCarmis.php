<?php

namespace App\Filament\Pages;

use App\Models\Carmis;
use App\Models\Goods;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class ImportCarmis extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-on-square';

    protected static ?string $navigationGroup = '卡密';

    protected static ?string $title = '导入卡密';

    protected static string $view = 'filament.pages.import-carmis';

    private const MAX_IMPORT = 10000;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(['goods_id' => null, 'is_loop' => false]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Select::make('goods_id')
                ->label('所属商品')
                ->options(fn () => Goods::query()->pluck('gd_name', 'id'))
                ->searchable()
                ->required(),
            Toggle::make('is_loop')->label('循环卡密'),
            Textarea::make('carmis_text')
                ->label('卡密列表')
                ->helperText('每行一个卡密，单次最多导入 '.self::MAX_IMPORT.' 条')
                ->rows(15)
                ->required()
                ->columnSpanFull(),
        ])->statePath('data');
    }

    public function import(): void
    {
        $data = $this->form->getState();
        $raw = str_replace("\r", '', $data['carmis_text']);
        $lines = array_values(array_filter(array_map('trim', explode("\n", $raw)), fn ($l) => $l !== ''));

        if (empty($lines)) {
            Notification::make()->title('请输入卡密内容')->danger()->send();

            return;
        }

        if (count($lines) > self::MAX_IMPORT) {
            Notification::make()
                ->title('单次最多导入 '.self::MAX_IMPORT.' 条，当前 '.count($lines).' 条')
                ->danger()
                ->send();

            return;
        }

        $now = now();
        $inserts = [];
        foreach ($lines as $line) {
            $inserts[] = [
                'goods_id' => $data['goods_id'],
                'status' => Carmis::STATUS_UNSOLD,
                'is_loop' => $data['is_loop'] ?? false,
                'carmi' => $line,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::transaction(fn () => Carmis::insert($inserts));

        Notification::make()
            ->title('成功导入 '.count($inserts).' 条卡密')
            ->success()
            ->send();

        $this->form->fill([
            'goods_id' => $data['goods_id'],
            'is_loop' => $data['is_loop'],
            'carmis_text' => '',
        ]);
    }
}

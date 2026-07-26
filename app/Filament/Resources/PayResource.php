<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PayResource\Pages;
use App\Models\Pay as PayModel;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema;

class PayResource extends Resource
{
    protected static ?string $model = PayModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = '配置';

    protected static ?string $label = '支付通道';

    public static function form(Form $form): Form
    {
        $fields = [
            TextInput::make('pay_name')->label('支付名称')->required(),
            TextInput::make('pay_check')->label('支付标识')->required(),
            Select::make('pay_method')->label('支付方式')->options([1 => '跳转', 2 => '扫码'])->required(),
            Select::make('pay_client')->label('支付场景')->options([1 => '电脑', 2 => '手机', 3 => '全部'])->default(1),
            TextInput::make('merchant_id')->label('商户ID'),
            Textarea::make('merchant_key')->label('商户KEY'),
            Textarea::make('merchant_pem')->label('商户密钥')->required(),
        ];

        // 微信 v3 证书字段仅在数据库已具备对应列时展示，
        // 避免未执行迁移的存量部署因写入不存在的列而报错
        if (Schema::hasColumn('pays', 'merchant_cert')) {
            $fields[] = Textarea::make('merchant_cert')
                ->label('商户证书 apiclient_cert.pem（仅微信 v3）')
                ->helperText('粘贴证书 PEM 内容，其它支付通道留空')
                ->rows(4);
            $fields[] = Textarea::make('merchant_private_key')
                ->label('商户私钥 apiclient_key.pem（仅微信 v3）')
                ->helperText('粘贴私钥 PEM 内容，其它支付通道留空')
                ->rows(4);
        }

        $fields[] = TextInput::make('pay_handleroute')->label('处理路由')->required();
        $fields[] = Toggle::make('is_open')->label('启用')->default(true);

        return $form->schema($fields);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_name')->label('名称')->searchable(),
                Tables\Columns\TextColumn::make('pay_check')->label('标识'),
                Tables\Columns\ToggleColumn::make('is_open')->label('启用'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([Tables\Filters\TrashedFilter::make()])
            ->actions([Tables\Actions\RestoreAction::make(), Tables\Actions\ForceDeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\RestoreBulkAction::make(), Tables\Actions\ForceDeleteBulkAction::make(), Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListPays::route('/')];
    }
}

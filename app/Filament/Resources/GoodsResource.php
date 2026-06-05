<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GoodsResource\Pages;
use App\Models\Carmis;
use App\Models\Goods;
use App\Models\GoodsGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class GoodsResource extends Resource
{
    protected static ?string $model = Goods::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = '商品';
    protected static ?string $label = '商品管理';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('group_id')->label('所属分类')->relationship('group', 'gp_name')->required(),
            TextInput::make('gd_name')->label('商品名称')->required()->maxLength(200),
            TextInput::make('gd_description')->label('商品描述')->maxLength(200),
            TextInput::make('gd_keywords')->label('关键字')->maxLength(200),
            FileUpload::make('picture')->label('商品图片')->image()->directory('goods'),
            TextInput::make('retail_price')->label('零售价')->numeric()->default(0),
            TextInput::make('actual_price')->label('实际售价')->numeric()->required(),
            TextInput::make('in_stock')->label('库存')->integer()->default(0),
            TextInput::make('ord')->label('排序权重')->integer()->default(1),
            TextInput::make('buy_limit_num')->label('限购数量')->integer()->default(0),
            Select::make('type')->label('商品类型')->options([1 => '自动发货', 2 => '人工处理'])->default(1),
            Textarea::make('wholesale_price_cnf')->label('批发价配置')->columnSpanFull(),
            Textarea::make('other_ipu_cnf')->label('代充输入框配置')->columnSpanFull(),
            TextInput::make('api_hook')->label('回调URL')->columnSpanFull(),
            RichEditor::make('buy_prompt')->label('购买提示')->columnSpanFull(),
            RichEditor::make('description')->label('商品详情')->columnSpanFull(),
            Toggle::make('is_open')->label('上架')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                ImageColumn::make('picture')->size(40),
                Tables\Columns\TextColumn::make('gd_name')->label('名称')->searchable(),
                Tables\Columns\TextColumn::make('group.gp_name')->label('分类'),
                Tables\Columns\TextColumn::make('actual_price')->label('售价')->sortable(),
                Tables\Columns\TextColumn::make('in_stock')->label('库存')->sortable(),
                Tables\Columns\TextColumn::make('sales_volume')->label('销量')->sortable(),
                ToggleColumn::make('is_open')->label('上架'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([Tables\Filters\TrashedFilter::make()])
            ->actions([Tables\Actions\RestoreAction::make(), Tables\Actions\ForceDeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\RestoreBulkAction::make(), Tables\Actions\ForceDeleteBulkAction::make(), Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGoods::route('/'),
            'create' => Pages\CreateGoods::route('/create'),
            'edit' => Pages\EditGoods::route('/{record}/edit'),
        ];
    }
}

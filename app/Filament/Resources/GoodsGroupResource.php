<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GoodsGroupResource\Pages;
use App\Models\GoodsGroup;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GoodsGroupResource extends Resource
{
    protected static ?string $model = GoodsGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = '商品';

    protected static ?string $label = '商品分类';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('gp_name')->label('分类名称')->required()->maxLength(200),
            TextInput::make('ord')->label('排序权重')->integer()->default(1),
            Toggle::make('is_open')->label('启用')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('gp_name')->label('名称')->searchable(),
                Tables\Columns\TextColumn::make('ord')->label('排序'),
                Tables\Columns\ToggleColumn::make('is_open')->label('启用'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->defaultSort('ord', 'desc')
            ->filters([Tables\Filters\TrashedFilter::make()])
            ->actions([Tables\Actions\RestoreAction::make(), Tables\Actions\ForceDeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\RestoreBulkAction::make(), Tables\Actions\ForceDeleteBulkAction::make(), Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListGoodsGroups::route('/')];
    }
}

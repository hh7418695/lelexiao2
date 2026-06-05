<?php

namespace App\Filament\Resources;

use App\Models\Carmis;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class CarmisResource extends Resource
{
    protected static ?string $model = Carmis::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = '卡密';
    protected static ?string $label = '卡密';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('goods_id')->label('所属商品')->relationship('goods', 'gd_name')->required(),
            Textarea::make('carmi')->label('卡密内容')->required()->rows(5),
            Select::make('status')->label('状态')->options([1 => '未售出', 2 => '已售出'])->default(1),
            Toggle::make('is_loop')->label('循环卡密'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('goods.gd_name')->label('商品')->searchable(),
                Tables\Columns\TextColumn::make('carmi')->label('卡密')->limit(50),
                Tables\Columns\TextColumn::make('status')->label('状态')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state == 1 ? '未售出' : '已售出'),
                Tables\Columns\IconColumn::make('is_loop')->boolean()->label('循环'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => CarmisResource\Pages\ListCarmis::route('/'),
            'create' => CarmisResource\Pages\CreateCarmis::route('/create'),
            'edit' => CarmisResource\Pages\EditCarmis::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Models\Coupon as CouponModel;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    protected static ?string $model = CouponModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = '营销';

    protected static ?string $label = '优惠码';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('coupon')->label('优惠码')->required()->maxLength(150),
            TextInput::make('discount')->label('优惠金额')->numeric()->required(),
            TextInput::make('ret')->label('剩余次数')->integer()->default(1),
            Toggle::make('is_open')->label('启用')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('coupon')->label('优惠码')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('discount')->label('优惠金额')->sortable(),
                Tables\Columns\TextColumn::make('ret')->label('剩余'),
                Tables\Columns\ToggleColumn::make('is_open')->label('启用'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([Tables\Filters\TrashedFilter::make()])
            ->actions([Tables\Actions\RestoreAction::make(), Tables\Actions\ForceDeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\RestoreBulkAction::make(), Tables\Actions\ForceDeleteBulkAction::make(), Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListCoupons::route('/')];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order as OrderModel;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = OrderModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = '订单';

    protected static ?string $label = '订单';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('status')->label('状态')->options(OrderModel::getStatusMap())->required(),
            Textarea::make('info')->label('订单详情')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('order_sn')->label('订单号')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('title')->label('标题')->limit(30),
                Tables\Columns\TextColumn::make('email')->label('邮箱')->copyable(),
                Tables\Columns\TextColumn::make('actual_price')->label('金额')->sortable(),
                Tables\Columns\SelectColumn::make('status')->label('状态')->options(OrderModel::getStatusMap()),
                Tables\Columns\TextColumn::make('created_at')->label('时间')->dateTime(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([Tables\Filters\TrashedFilter::make()])
            ->actions([Tables\Actions\RestoreAction::make(), Tables\Actions\ForceDeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\RestoreBulkAction::make(), Tables\Actions\ForceDeleteBulkAction::make(), Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListOrders::route('/')];
    }
}

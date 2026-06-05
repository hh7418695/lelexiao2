<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmailtplResource\Pages;
use App\Models\Emailtpl as EmailtplModel;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmailtplResource extends Resource
{
    protected static ?string $model = EmailtplModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = '配置';

    protected static ?string $label = '邮件模板';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('tpl_name')->label('模板名称')->required(),
            TextInput::make('tpl_token')->label('模板标识')->required(),
            Textarea::make('tpl_content')->label('模板内容')->required()->rows(20)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([Tables\Columns\TextColumn::make('tpl_name')->searchable(), Tables\Columns\TextColumn::make('tpl_token')])
            ->filters([Tables\Filters\TrashedFilter::make()])
            ->actions([Tables\Actions\RestoreAction::make(), Tables\Actions\ForceDeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\RestoreBulkAction::make(), Tables\Actions\ForceDeleteBulkAction::make(), Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListEmailtpls::route('/')];
    }
}

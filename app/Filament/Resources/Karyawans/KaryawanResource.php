<?php

namespace App\Filament\Resources\Karyawans;

use App\Filament\Resources\Karyawans\Pages\ManageKaryawans;
use App\Models\Karyawan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KaryawanResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'karyawan';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nmkaryawan')
                    ->label('Nama Karyawan')
                    ->required()
                    ->placeholder('Masukkan nama karyawan')
                    ->maxLength(55),
                Textarea::make('alamat')
                    ->rows(3)
                    ->autofocus()
                    ->required()
                    ->label('Alamat Karyawan')
                    ->placeholder('Masukkan Alamat'),
                 TextInput::make('nohp')
                    ->label('Nomor HP')
                    ->required()
                    ->placeholder('Masukkan No HP Karyawan')
                    ->maxLength(14),
                FileUpload::make('foto')
                    ->label('Upload Foto')
                    ->image()
                    ->disk('public')
                    ->directory('foto_karyawan')
                    ->visibility('public')
                    ->imagePreviewHeight('80')
                    ->loadingIndicatorPosition('left')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('karyawan')
            ->columns([
                ImageColumn::make('foto')
                       ->imageHeight(50)
                       ->disk('public')
                       ->circular(),

                TextColumn::make('nmkaryawan')
                       ->searchable(),
                TextColumn::make('alamat')
                       ->searchable(),
                TextColumn::make('nohp')
                       ->searchable(),    
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageKaryawans::route('/'),
        ];
    }
}

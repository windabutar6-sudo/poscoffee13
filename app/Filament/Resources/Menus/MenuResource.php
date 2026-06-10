<?php

namespace App\Filament\Resources\Menus;

use App\Filament\Resources\Menus\Pages\ManageMenus;
use App\Models\Menu;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Factories\Relationship;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'menu';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nmmenu')
                    ->required()
                    ->maxLength(255),
                    Select::make('category_id')
                    ->Relationship('category', 'nmcategory')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                TextInput::make('desc')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('gambar')
                    ->label('Upload Gambar')
                    ->image()
                    ->disk('public')
                    ->directory('foto_menu')
                    ->visibility('public')
                    ->imagePreviewHeight('80')
                    ->loadingIndicatorPosition('left'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('menu')
            ->columns([
                TextColumn::make('nmmenu')
                    ->searchable(),
                TextColumn::make('category.nmcategory')
                    ->searchable(),
                TextColumn::make('harga')
                    ->searchable(),
                TextColumn::make('desc')
                    ->searchable(),    
                ImageColumn::make('gambar')
                    ->imageHeight(50)
                    ->disk('public')
                    ->circular(),   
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
            'index' => ManageMenus::route('/'),
        ];
    }
}

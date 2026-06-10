<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Models\Order;
use BackedEnum;
use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set as UtilitiesSet;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Ramsey\Collection\Set;
use SebastianBergmann\Type\TrueType;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'order';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tgl_order')
                    ->required(),
                Select::make('pelanggan_id')
                    ->relationship('pelanggan', 'nmpelanggan')
                    ->required(),  
                Select::make('karyawan_id')
                    ->relationship('karyawan', 'nmkaryawan')
                    ->required(),
                Select::make('meja_id')
                    ->relationship('meja', 'nomor')
                    ->required(),
                Repeater::make('detail')
                    ->relationship()
                    ->schema([
                        Select::make('menu_id')
                            ->relationship('menu', 'nmmenu')
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, UtilitiesSet $set) {
                                $menu = \App\Models\Menu::find($state);
                                if ($menu) {
                                    $set('harga', $menu->harga);
                                }
                            }),
                        TextInput::make('harga')
                            ->numeric()
                            ->required()
                            ->reactive(),
                        TextInput::make('qty')
                            ->numeric()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ( Get $get, UtilitiesSet $set) {
                                $set('sub_total', $get('harga') * $get('qty'));
                            }),
                        TextInput::make('sub_total')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->columns(1)
                    ->defaultItems(1)
                    ->reactive()
                    ->afterStateUpdated(function (Get $get, UtilitiesSet $set) {
                        $total = collect($get('detail'))
                        ->sum(fn ($item) => $item['sub_total'] ?? 0);

                    $set('grand_total', $total);
                }),

            TextInput::make('grand_total')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(),
            Select::make('status')
                ->options([
                    'new' => 'new',
                    'proses' => 'proses',
                
                ])
              
                 ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('order')
            ->columns([
                TextColumn::make('tgl_order')->date()->sortable(),

                TextColumn::make('pelanggan.nmpelanggan')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('karyawan.nmkaryawan')
                    ->label('Karyawan')
                    ->searchable(),
                TextColumn::make('meja_id')
                    ->label('Meja', 'nomor')
                    ->searchable(),    
                TextColumn::make('grand_total')
                    ->label('Grand Total')
                    ->money('IDR', true)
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
            'index' => ManageOrders::route('/'),
        ];
    }
}
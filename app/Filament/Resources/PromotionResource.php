<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromotionResource\Pages;
use App\Models\Promotion;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Illuminate\Support\Str;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $navigationLabel = 'Promocje';

    protected static ?string $modelLabel = 'promocja';

    protected static ?string $pluralModelLabel = 'promocje';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->components([
                Forms\Components\TextInput::make('title')
                    ->label('Tytuł')
                    ->required()
                    ->maxLength(255)
                    ->live(debounce: 500)
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (empty($state)) {
                            $set('slug', '');
                        } else {
                            $set('slug', Str::slug($state));
                        }
                    }),

                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Opis')
                    ->maxLength(65535),

                Forms\Components\TextInput::make('category')
                    ->label('Kategoria')
                    ->maxLength(255),

                Forms\Components\TextInput::make('discount')
                    ->label('Rabat')
                    ->maxLength(255),

                Forms\Components\TextInput::make('location')
                    ->label('Lokalizacja')
                    ->maxLength(255),

                Forms\Components\FileUpload::make('image')
                    ->label('Zdjęcie')
                    ->image()
                    ->directory('promotions'),

                Forms\Components\DatePicker::make('valid_from')
                    ->label('Ważna od'),

                Forms\Components\DatePicker::make('valid_until')
                    ->label('Ważna do'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Aktywna')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Zdjęcie')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Tytuł')
                    ->searchable(),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategoria')
                    ->searchable(),

                Tables\Columns\TextColumn::make('discount')
                    ->label('Rabat'),

                Tables\Columns\TextColumn::make('valid_until')
                    ->label('Ważna do')
                    ->date(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktywna')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategoria')
                    ->options([
                        'Moda' => 'Moda',
                        'Gastronomia' => 'Gastronomia',
                        'Usługi' => 'Usługi',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status aktywności'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}

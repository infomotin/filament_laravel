<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConferenceResource\Pages;
use App\Filament\Resources\ConferenceResource\RelationManagers;
use App\Models\Conference;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ConferenceResource extends Resource
{
    protected static ?string $model = Conference::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Conference Name')
                    ->helperText('Name of the conference')
                    ->hint('Name of the conference')
                    ->required()
                    ->markAsRequired(false),
                Forms\Components\TextInput::make('region')
                    ->label('Region')
                    ->helperText('Region of the conference')
                    ->hint('Region of the conference')
                    ->required()
                    ->markAsRequired(),
                Forms\Components\TextInput::make('description')
                    ->label('Description')
                    ->helperText('Description of the conference')
                    ->hint('Description of the conference')
                    ->required(),
                Forms\Components\TextInput::make('location')
                    ->label('Location')
                    ->helperText('Location of the conference')
                    ->hint('Location of the conference')
                    ->required(),
                Forms\Components\DateTimePicker::make('starts_at')
                    ->label('Starts At')
                    ->helperText('Starts At of the conference')
                    ->hint('Starts At of the conference')
                    ->default(now())
                    ->required(),
                Forms\Components\DateTimePicker::make('ends_at')
                    ->label('Ends At')
                    ->helperText('Ends At of the conference')
                    ->hint('Ends At of the conference')
                    ->default(now()->addDays(7))
                    ->required(),
                Forms\Components\TextInput::make('status')
                    ->label('Status')
                    ->helperText('Status of the conference')
                    ->hint('Status of the conference')
                    ->maxLength(1)
                    ->default('Y')
                    ->required(),
                Forms\Components\Select::make('venue_id')
                    ->relationship('venue', 'name')
                    ->label('Venue')
                    ->helperText('Venue of the conference')
                                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('region')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location')
                    ->searchable(),
                Tables\Columns\TextColumn::make('starts_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ends_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('venue.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListConferences::route('/'),
            'create' => Pages\CreateConference::route('/create'),
            'edit' => Pages\EditConference::route('/{record}/edit'),
        ];
    }
}

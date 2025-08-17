<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class UserResource extends Resource
{
    protected static $model = User::class;

    protected static $navigationIcon = 'heroicon-o-users';

    protected static $navigationGroup = 'Gestion des utilisateurs';

    public static function form(Form $form)
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nom complet')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->required()
                            ->minLength(8),

                        Forms\Components\Select::make('role_id')
                            ->label('Rôle')
                            ->options(Role::all()->pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        Forms\Components\Select::make('class_id')
                            ->label('Classe')
                            ->options(SchoolClass::all()->pluck('name', 'id'))
                            ->searchable(),

                        Forms\Components\TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\DatePicker::make('birth_date')
                            ->label('Date de naissance'),

                        Forms\Components\Textarea::make('address')
                            ->label('Adresse')
                            ->maxLength(500)
                            ->rows(3),
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table)
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('role.name')
                    ->label('Rôle')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state == 'admin') return 'danger';
                        if ($state == 'teacher') return 'warning';
                        if ($state == 'student') return 'success';
                        return 'gray';
                    }),

                Tables\Columns\TextColumn::make('schoolClass.name')
                    ->label('Classe')
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role_id')
                    ->label('Rôle')
                    ->options(Role::all()->pluck('name', 'id')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations()
    {
        return [
            //
        ];
    }

    public static function getPages()
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

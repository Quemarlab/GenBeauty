<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            Select::make('roles')->label('Role')->relationship('roles', 'name', fn ($query) => auth()->user()?->hasRole('admin') ? $query : $query->where('name', '!=', 'admin'))
                ->required()->preload()->multiple()
                ->helperText('Artist: sees only bookings assigned to them · Accountant: sees bookings & takes payments · Editor: website content only · Manager: everything except system admin.'),
            TextInput::make('password')->password()->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->minLength(10)
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state))
                ->helperText('At least 10 characters. On edit, leave blank to keep the current password.'),
        ]);
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Administration';
    protected static ?string $navigationLabel = 'User Management';

    public static function canViewAny(): bool
    {
        return Filament::auth()->user()?->hasRole('Super Admin') === true;
    }

    public static function canCreate(): bool { return static::canViewAny(); }
    public static function canView(Model $record): bool { return static::canViewAny(); }
    public static function canEdit(Model $record): bool
    {
        return static::canViewAny() && ! $record->hasRole('Super Admin');
    }
    public static function canDelete(Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Account details')->schema([
                Forms\Components\TextInput::make('name')->required()->maxLength(255),
                Forms\Components\TextInput::make('email')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
                Forms\Components\Select::make('status')->options(['active'=>'Active','inactive'=>'Inactive','suspended'=>'Suspended'])->default('active')->required()->in(['active','inactive','suspended']),
                Forms\Components\Select::make('role_id')->label('Role')->options(fn () => Role::query()->where('guard_name','web')->where('name','!=','Super Admin')->orderBy('name')->pluck('name','id')->all())->required()->searchable()->rules(['exists:roles,id'])->helperText('Assign an existing non-Super Admin role.'),
                Forms\Components\TextInput::make('password')->password()->revealable()->required(fn (string $operation) => $operation === 'create')->rule(Password::min(12))->confirmed()->dehydrated(fn ($state) => filled($state))->helperText('Leave blank when editing to retain the existing password.'),
                Forms\Components\TextInput::make('password_confirmation')->password()->revealable()->required(fn (Forms\Get $get) => filled($get('password')))->dehydrated(false),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('email')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('roles.name')->badge(),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {'active'=>'success','suspended'=>'danger',default=>'gray'}),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([
            Tables\Filters\SelectFilter::make('status')->options(['active'=>'Active','inactive'=>'Inactive','suspended'=>'Suspended']),
            Tables\Filters\SelectFilter::make('roles')->relationship('roles','name'),
        ])->actions([Tables\Actions\EditAction::make()])->defaultSort('created_at','desc');
    }

    public static function getPages(): array
    {
        return ['index'=>Pages\ListUsers::route('/'),'create'=>Pages\CreateUser::route('/create'),'edit'=>Pages\EditUser::route('/{record}/edit')];
    }

    public static function resolveAssignableRole($id): Role
    {
        $role = Role::query()->whereKey($id)->where('guard_name','web')->where('name','!=','Super Admin')->first();
        if (! $role) {
            throw \Illuminate\Validation\ValidationException::withMessages(['data.role_id'=>'Select an allowed role.']);
        }
        return $role;
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'System Administration';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn (string $context): bool => $context === 'create'),

                    Forms\Components\Select::make('generation_level')
                        ->options([
                            1 => 'Grandparent (Root Ancestor)',
                            2 => 'Parent / Aunt / Uncle',
                            3 => 'Child / Cousin',
                            4 => 'Great-Grandchild',
                        ])
                        ->default(1)
                        ->required(),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Account Active')
                        ->default(true),

                    Forms\Components\Toggle::make('is_super_admin')
                        ->label('Super Administrator Access')
                        ->default(false),
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('generation_role_name')
                    ->label('Role / Hierarchy')
                    ->badge()
                    ->color(fn (User $record): string => match ($record->generation_level) {
                        1 => 'purple',
                        2 => 'info',
                        3 => 'success',
                        4 => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('is_super_admin')
                    ->label('Super Admin')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_super_admin'),
                Tables\Filters\SelectFilter::make('generation_level')
                    ->options([
                        1 => 'Grandparent',
                        2 => 'Parent',
                        3 => 'Child',
                        4 => 'Great-Grandchild',
                    ]),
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

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        if (!$user || $user->isSuperAdmin()) {
            return $query;
        }

        // Non-super-admin can only manage user accounts at their level below
        return $query->where('id', $user->id)
                     ->orWhere('generation_level', $user->generation_level + 1);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}

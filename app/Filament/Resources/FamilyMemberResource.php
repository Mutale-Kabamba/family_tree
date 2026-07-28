<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FamilyMemberResource\Pages;
use App\Models\FamilyMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FamilyMemberResource extends Resource
{

    protected static ?string $model = FamilyMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'System Administration';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\TextInput::make('first_name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('last_name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('maiden_name')
                        ->maxLength(255),

                    Forms\Components\Select::make('gender')
                        ->options([
                            'male' => 'Male',
                            'female' => 'Female',
                            'other' => 'Other',
                        ])
                        ->default('male')
                        ->required(),

                    Forms\Components\Select::make('generation_level')
                        ->label('Generation Hierarchy')
                        ->options([
                            1 => 'Grandparent (Root Ancestor)',
                            2 => 'Parent / Aunt / Uncle',
                            3 => 'Child / Cousin',
                            4 => 'Great-Grandchild',
                        ])
                        ->default(1)
                        ->required(),

                    Forms\Components\DatePicker::make('birth_date'),

                    Forms\Components\DatePicker::make('death_date'),

                    Forms\Components\Select::make('user_id')
                        ->label('Linked User Account')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->nullable(),

                    Forms\Components\FileUpload::make('avatar_path')
                        ->label('Profile Avatar Photo')
                        ->directory('avatars')
                        ->image()
                        ->avatar()
                        ->imageEditor()
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('bio')
                        ->columnSpanFull()
                        ->rows(3),
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar_path')
                    ->label('Photo')
                    ->defaultImageUrl(fn (FamilyMember $record): string => $record->avatar_url)
                    ->circular(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Full Name')
                    ->searchable(['first_name', 'last_name', 'maiden_name'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('generation_role_name')
                    ->label('Role')
                    ->badge()
                    ->color(fn (FamilyMember $record): string => match ($record->generation_level) {
                        1 => 'purple',
                        2 => 'info',
                        3 => 'success',
                        4 => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('gender')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'danger',
                        default => 'purple',
                    }),

                Tables\Columns\TextColumn::make('birth_date')
                    ->date('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Linked Account')
                    ->placeholder('No Account Linked'),

                Tables\Columns\TextColumn::make('descendant_count')
                    ->label('Descendants')
                    ->badge()
                    ->color('success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('generation_level')
                    ->options([
                        1 => 'Grandparent',
                        2 => 'Parent',
                        3 => 'Child',
                        4 => 'Great-Grandchild',
                    ]),
                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn () => auth()->user()?->isSuperAdmin()),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()?->isSuperAdmin()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->isSuperAdmin()),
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

        // Non-super-admin can only manage:
        // 1. Their own profile record
        // 2. Offspring at their level below ($user->generation_level + 1)
        // 3. Family members created by them
        $myMemberId = $user->familyMember?->id ?? 0;

        return $query->where(function (\Illuminate\Database\Eloquent\Builder $q) use ($user, $myMemberId) {
            $q->where('user_id', $user->id)
              ->orWhere('created_by_user_id', $user->id)
              ->orWhere('generation_level', $user->generation_level + 1);
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFamilyMembers::route('/'),
            'create' => Pages\CreateFamilyMember::route('/create'),
            'edit' => Pages\EditFamilyMember::route('/{record}/edit'),
        ];
    }
}

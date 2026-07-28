<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParentChildResource\Pages;
use App\Models\FamilyMember;
use App\Models\ParentChild;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParentChildResource extends Resource
{
    protected static ?string $model = ParentChild::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'System Administration';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $label = 'Parent-Child Link';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\Select::make('parent_id')
                        ->label('Parent Family Member')
                        ->options(FamilyMember::all()->pluck('full_name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('child_id')
                        ->label('Child Family Member')
                        ->options(FamilyMember::all()->pluck('full_name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('relationship_type')
                        ->options([
                            'biological' => 'Biological Child',
                            'adoptive' => 'Adoptive Child',
                            'step' => 'Stepchild',
                        ])
                        ->default('biological')
                        ->required(),
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('parent.full_name')
                    ->label('Parent Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('parent.generation_role_name')
                    ->label('Parent Role')
                    ->badge(),

                Tables\Columns\TextColumn::make('child.full_name')
                    ->label('Child Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('child.generation_role_name')
                    ->label('Child Role')
                    ->badge(),

                Tables\Columns\TextColumn::make('relationship_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'biological' => 'success',
                        'adoptive' => 'info',
                        'step' => 'warning',
                        default => 'gray',
                    }),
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

        return $query->whereHas('parent', function (\Illuminate\Database\Eloquent\Builder $q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('created_by_user_id', $user->id)
              ->orWhere('generation_level', $user->generation_level);
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParentChildren::route('/'),
            'create' => Pages\CreateParentChild::route('/create'),
            'edit' => Pages\EditParentChild::route('/{record}/edit'),
        ];
    }
}

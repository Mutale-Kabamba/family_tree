<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnershipResource\Pages;
use App\Models\FamilyMember;
use App\Models\Partnership;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PartnershipResource extends Resource
{
    protected static ?string $model = Partnership::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'System Administration';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $label = 'Spouse & Partnership';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\Select::make('person_1_id')
                        ->label('Person 1')
                        ->options(FamilyMember::all()->pluck('full_name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('person_2_id')
                        ->label('Person 2')
                        ->options(FamilyMember::all()->pluck('full_name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->options([
                            'married'   => '💍 Married',
                            'fiance'    => '💎 Fiancé / Fiancée',
                            'girlfriend' => '❤️ Girlfriend / Boyfriend',
                            'co-parent' => '👶 Co-Parent (Unmarried)',
                            'partnered' => '🤝 Partnered',
                            'divorced'  => '💔 Divorced',
                            'widowed'   => '🕊️ Widowed',
                        ])
                        ->default('married')
                        ->required(),

                    Forms\Components\DatePicker::make('marriage_date'),
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person1.full_name')
                    ->label('Person 1')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('person2.full_name')
                    ->label('Person 2')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'married'   => '💍 Married',
                        'fiance'    => '💎 Fiancé/Fiancée',
                        'girlfriend' => '❤️ Partner',
                        'co-parent' => '👶 Co-Parent',
                        'partnered' => '🤝 Partnered',
                        'divorced'  => '💔 Divorced',
                        'widowed'   => '🕊️ Widowed',
                        default     => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'married'   => 'success',
                        'fiance'    => 'info',
                        'girlfriend' => 'primary',
                        'co-parent' => 'warning',
                        'partnered' => 'info',
                        'divorced'  => 'danger',
                        'widowed'   => 'gray',
                        default     => 'gray',
                    }),

                Tables\Columns\TextColumn::make('marriage_date')
                    ->date('Y-m-d')
                    ->sortable(),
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

        return $query->where(function (\Illuminate\Database\Eloquent\Builder $q) use ($user) {
            $q->whereHas('person1', function (\Illuminate\Database\Eloquent\Builder $sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by_user_id', $user->id)
                    ->orWhere('generation_level', $user->generation_level);
            })->orWhereHas('person2', function (\Illuminate\Database\Eloquent\Builder $sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by_user_id', $user->id)
                    ->orWhere('generation_level', $user->generation_level);
            });
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPartnerships::route('/'),
            'create' => Pages\CreatePartnership::route('/create'),
            'edit' => Pages\EditPartnership::route('/{record}/edit'),
        ];
    }
}

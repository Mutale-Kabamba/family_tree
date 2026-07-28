<?php

namespace App\Filament\Pages;

use App\Models\FamilyMember;
use App\Models\Partnership;
use App\Models\User;
use App\Services\AccountProvisioningService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class MyFamilyPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = null;

    protected static ?string $navigationLabel = 'My Family';

    protected static ?string $title = 'My Family & Offspring Management';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.my-family';

    // Active tab state: 'add-offspring', 'my-created-offspring', 'personal-profile', 'all-users'
    public string $activeTab = 'add-offspring';

    // Search query for All System Users tab
    public string $userSearch = '';

    // Form states
    public ?array $spouseData = [];
    public ?array $offspringData = [];
    public ?array $editChildData = [];
    public ?array $editSpouseData = [];

    // Modal state IDs
    public ?int $editingChildId = null;
    public ?int $editingSpouseId = null;

    public function mount(): void
    {
        $this->spouseForm->fill();
        $this->offspringForm->fill();
        $this->editChildForm->fill();
        $this->editSpouseForm->fill();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    protected function getForms(): array
    {
        return ['spouseForm', 'offspringForm', 'editChildForm', 'editSpouseForm'];
    }

    public function spouseForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('First Name *')
                    ->placeholder('e.g. Jane')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('last_name')
                    ->label('Last Name *')
                    ->placeholder('e.g. Vance')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('gender')
                    ->label('Gender *')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('Relationship Type *')
                    ->options([
                        'married'    => '💍 Married',
                        'fiance'     => '💎 Fiancé / Fiancée',
                        'girlfriend' => '❤️ Girlfriend / Boyfriend',
                        'co-parent'  => '👶 Co-Parent (Unmarried)',
                        'partnered'  => '🤝 Partnered',
                        'divorced'   => '💔 Divorced',
                        'widowed'    => '🕊️ Widowed',
                    ])
                    ->required()
                    ->default('married'),

                Forms\Components\DatePicker::make('marriage_date')
                    ->label('Marriage / Partnership Date')
                    ->nullable(),
            ])
            ->columns(2)
            ->statePath('spouseData');
    }

    public function offspringForm(Form $form): Form
    {
        $user = Auth::user();
        $nextLevel = $user ? min(4, $user->generation_level + 1) : 2;

        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('FIRST NAME *')
                    ->placeholder('e.g. Samuel')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('last_name')
                    ->label('LAST NAME *')
                    ->placeholder('e.g. Vance')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('maiden_name')
                    ->label('MAIDEN NAME (OPTIONAL)')
                    ->placeholder('If applicable')
                    ->maxLength(255)
                    ->nullable(),

                Forms\Components\TextInput::make('email')
                    ->label('EMAIL ADDRESS (PROVISION ACCOUNT)')
                    ->placeholder('samuel@family.test')
                    ->email()
                    ->nullable()
                    ->unique('users', 'email')
                    ->helperText("Provides login access to Level {$nextLevel} dashboard."),

                Forms\Components\Select::make('gender')
                    ->label('GENDER *')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
                    ->required()
                    ->default('male'),

                Forms\Components\Select::make('relationship_type')
                    ->label('RELATIONSHIP TYPE *')
                    ->options([
                        'biological' => 'Biological Child',
                        'adoptive'   => 'Adoptive Child',
                        'step'       => 'Step Child',
                    ])
                    ->required()
                    ->default('biological'),

                Forms\Components\DatePicker::make('birth_date')
                    ->label('BIRTH DATE')
                    ->nullable(),

                Forms\Components\Textarea::make('bio')
                    ->label('BIOGRAPHY / NOTES')
                    ->placeholder('Brief biography or details...')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
            ])
            ->columns(2)
            ->statePath('offspringData');
    }

    public function editChildForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('First Name *')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('last_name')
                    ->label('Last Name *')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('maiden_name')
                    ->label('Maiden Name (Optional)')
                    ->nullable()
                    ->maxLength(255),

                Forms\Components\Select::make('gender')
                    ->label('Gender *')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
                    ->required(),

                Forms\Components\DatePicker::make('birth_date')
                    ->label('Birth Date')
                    ->nullable(),

                Forms\Components\Textarea::make('bio')
                    ->label('Biography / Notes')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
            ])
            ->columns(2)
            ->statePath('editChildData');
    }

    public function editSpouseForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('First Name *')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('last_name')
                    ->label('Last Name *')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('gender')
                    ->label('Gender *')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('Relationship Type *')
                    ->options([
                        'married'    => '💍 Married',
                        'fiance'     => '💎 Fiancé / Fiancée',
                        'girlfriend' => '❤️ Girlfriend / Boyfriend',
                        'co-parent'  => '👶 Co-Parent (Unmarried)',
                        'partnered'  => '🤝 Partnered',
                        'divorced'   => '💔 Divorced',
                        'widowed'    => '🕊️ Widowed',
                    ])
                    ->required(),

                Forms\Components\DatePicker::make('marriage_date')
                    ->label('Marriage / Partnership Date')
                    ->nullable(),
            ])
            ->columns(2)
            ->statePath('editSpouseData');
    }

    public function openEditChildModal(int $childId): void
    {
        $child = FamilyMember::find($childId);
        if (!$child) return;

        $this->editingChildId = $childId;
        $this->editChildForm->fill([
            'first_name'  => $child->first_name,
            'last_name'   => $child->last_name,
            'maiden_name' => $child->maiden_name,
            'gender'      => $child->gender,
            'birth_date'  => $child->birth_date?->format('Y-m-d'),
            'bio'         => $child->bio,
        ]);
    }

    public function updateChild(): void
    {
        if (!$this->editingChildId) return;

        $child = FamilyMember::find($this->editingChildId);
        if (!$child) return;

        // Use statePath array directly — getState() returns nested data when statePath is set
        $data = $this->editChildData ?? [];
        $child->update([
            'first_name'  => $data['first_name'] ?? $child->first_name,
            'last_name'   => $data['last_name']  ?? $child->last_name,
            'maiden_name' => $data['maiden_name'] ?? null,
            'gender'      => $data['gender']      ?? $child->gender,
            'birth_date'  => $data['birth_date']  ?? null,
            'bio'         => $data['bio']          ?? null,
        ]);

        $this->editingChildId = null;
        Notification::make()->title("Updated {$child->full_name}'s details successfully!")->success()->send();
    }

    public function closeEditChildModal(): void
    {
        $this->editingChildId = null;
    }

    public function openEditSpouseModal(int $spouseId): void
    {
        $user = Auth::user();
        $member = $user?->familyMember;
        $spouse = FamilyMember::find($spouseId);
        if (!$spouse || !$member) return;

        $partnership = Partnership::where(function ($q) use ($member, $spouse) {
            $q->where('person_1_id', $member->id)->where('person_2_id', $spouse->id);
        })->orWhere(function ($q) use ($member, $spouse) {
            $q->where('person_1_id', $spouse->id)->where('person_2_id', $member->id);
        })->first();

        $this->editingSpouseId = $spouseId;
        $this->editSpouseForm->fill([
            'first_name'    => $spouse->first_name,
            'last_name'     => $spouse->last_name,
            'gender'        => $spouse->gender,
            'status'        => $partnership?->status ?? 'married',
            'marriage_date' => $partnership?->marriage_date?->format('Y-m-d'),
        ]);
    }

    public function updateSpouse(): void
    {
        if (!$this->editingSpouseId) return;

        $user = Auth::user();
        $member = $user?->familyMember;
        $spouse = FamilyMember::find($this->editingSpouseId);
        if (!$spouse || !$member) return;

        // Use statePath array directly — getState() returns nested data when statePath is set
        $data = $this->editSpouseData ?? [];
        $spouse->update([
            'first_name' => $data['first_name'] ?? $spouse->first_name,
            'last_name'  => $data['last_name']  ?? $spouse->last_name,
            'gender'     => $data['gender']      ?? $spouse->gender,
        ]);

        // Upsert partnership: create if it doesn't exist (e.g. co-parent via parent_child only)
        $partnership = Partnership::where(function ($q) use ($member, $spouse) {
            $q->where('person_1_id', $member->id)->where('person_2_id', $spouse->id);
        })->orWhere(function ($q) use ($member, $spouse) {
            $q->where('person_1_id', $spouse->id)->where('person_2_id', $member->id);
        })->first();

        if ($partnership) {
            $partnership->update([
                'status'        => $data['status'] ?? $partnership->status,
                'marriage_date' => $data['marriage_date'] ?? $partnership->marriage_date,
            ]);
        } else {
            // No formal partnership row yet — create one (covers co-parent-only relationships)
            Partnership::create([
                'person_1_id'   => $member->id,
                'person_2_id'   => $spouse->id,
                'status'        => $data['status'] ?? 'partnered',
                'marriage_date' => $data['marriage_date'] ?? null,
            ]);
        }

        $this->editingSpouseId = null;
        Notification::make()->title("Updated {$spouse->full_name}'s details successfully!")->success()->send();
    }

    public function closeEditSpouseModal(): void
    {
        $this->editingSpouseId = null;
    }

    public function addSpouse(): void
    {
        $user = Auth::user();
        $member = $user?->familyMember;

        if (!$member) {
            Notification::make()->title('No family member profile found.')->danger()->send();
            return;
        }

        $data = $this->spouseForm->getState();

        $spouse = FamilyMember::create([
            'created_by_user_id' => $user->id,
            'first_name'         => $data['first_name'],
            'last_name'          => $data['last_name'],
            'gender'             => $data['gender'],
            'generation_level'   => $user->generation_level,
        ]);

        Partnership::create([
            'person_1_id'   => $member->id,
            'person_2_id'   => $spouse->id,
            'status'        => $data['status'],
            'marriage_date' => $data['marriage_date'] ?? null,
        ]);

        Notification::make()->title('Spouse / Partner added successfully!')->success()->send();
        $this->spouseForm->fill();
    }

    public function addOffspring(AccountProvisioningService $provisioning): void
    {
        $user = Auth::user();

        if ($user->generation_level >= 4) {
            Notification::make()->title('Level 4 members cannot create offspring.')->danger()->send();
            return;
        }

        $data = $this->offspringForm->getState();
        $result = $provisioning->provisionOffspring($user, $data);

        $msg = 'Child added to Generation ' . ($user->generation_level + 1) . '!';
        if ($result['user']) {
            $msg .= " Account: {$result['user']->email} | Temp Password: {$result['plain_password']}";
        }

        Notification::make()->title($msg)->success()->send();
        $this->offspringForm->fill();
    }

    public function getViewData(): array
    {
        $user   = Auth::user();
        $member = $user?->familyMember;

        // Lineage Stats
        $totalMembers      = FamilyMember::count();
        $livingMembers     = FamilyMember::whereNull('death_date')->count();
        $totalGenerations  = FamilyMember::max('generation_level') ?? 0;
        $totalPartnerships = Partnership::count();

        // My Family Stats
        $myChildrenCount  = $member ? $member->children()->count() : 0;
        $myDescendants    = $member ? $member->descendant_count : 0;
        $mySpousesCount   = $member ? $member->spouses->count() : 0;
        $provisionedCount = $user ? FamilyMember::where('created_by_user_id', $user->id)->whereNotNull('user_id')->count() : 0;

        // Offspring created by this user
        $createdOffspring = $user ? FamilyMember::with('user', 'children')
            ->where('created_by_user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get() : collect();

        // All system users (for admin tab)
        $usersQuery = User::with('familyMember');
        if ($this->userSearch) {
            $usersQuery->where(function ($q) {
                $q->where('name', 'like', "%{$this->userSearch}%")
                  ->orWhere('email', 'like', "%{$this->userSearch}%");
            });
        }
        $allUsers = $usersQuery->orderBy('generation_level')->orderBy('name')->get();

        $spouses  = $member ? $member->spouses : collect();
        $children = $member ? $member->children()->with('user')->get() : collect();
        $parents  = $member ? $member->parents : collect();

        return [
            'user'                => $user,
            'member'              => $member,
            'spouses'             => $spouses,
            'children'            => $children,
            'parents'             => $parents,
            'canAddChild'         => $user && $user->generation_level < 4,
            'totalMembers'        => $totalMembers,
            'livingMembers'       => $livingMembers,
            'totalGenerations'    => $totalGenerations,
            'totalPartnerships'   => $totalPartnerships,
            'myChildrenCount'     => $myChildrenCount,
            'myDescendants'       => $myDescendants,
            'mySpousesCount'      => $mySpousesCount,
            'provisionedCount'    => $provisionedCount,
            'createdOffspring'    => $createdOffspring,
            'allUsers'            => $allUsers,
        ];
    }
}

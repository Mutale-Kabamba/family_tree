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
use Illuminate\Support\Facades\Hash;

class MyFamilyPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'My Family';

    protected static ?string $title = 'My Family & Offspring Management';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.my-family';

    // Active tab state: 'add-offspring', 'my-created-offspring', 'personal-profile', 'all-users'
    public string $activeTab = 'add-offspring';

    // Search query for All System Users tab
    public string $userSearch = '';

    // Spouse form state
    public ?array $spouseData = [];

    // Offspring form state
    public ?array $offspringData = [];

    public function mount(): void
    {
        $this->spouseForm->fill();
        $this->offspringForm->fill();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    protected function getForms(): array
    {
        return ['spouseForm', 'offspringForm'];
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

<?php

namespace Database\Seeders;

use App\Models\FamilyMember;
use App\Models\ParentChild;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FamilyTreeSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        // ==========================================
        // SUPER ADMIN ACCOUNT
        // ==========================================
        User::create([
            'name' => 'System Super Admin',
            'email' => 'admin@family.test',
            'password' => $defaultPassword,
            'generation_level' => 1,
            'is_active' => true,
            'is_super_admin' => true,
        ]);

        // ==========================================
        // GENERATION LEVEL 1: Root Ancestors / Grandparents
        // ==========================================
        $uArthur = User::create([
            'name' => 'Arthur Vance',
            'email' => 'grandparent@family.test',
            'password' => $defaultPassword,
            'generation_level' => 1,
            'is_active' => true,
            'is_super_admin' => false,
        ]);

        $fmArthur = FamilyMember::create([
            'user_id' => $uArthur->id,
            'created_by_user_id' => $uArthur->id,
            'first_name' => 'Arthur',
            'last_name' => 'Vance',
            'gender' => 'male',
            'birth_date' => '1945-03-12',
            'bio' => 'Family Patriarch and founder of the Vance family legacy. Retired engineer and avid woodworking craftsman.',
            'generation_level' => 1,
        ]);

        $fmEleanor = FamilyMember::create([
            'user_id' => null,
            'created_by_user_id' => $uArthur->id,
            'first_name' => 'Eleanor',
            'last_name' => 'Vance',
            'maiden_name' => 'Stanton',
            'gender' => 'female',
            'birth_date' => '1948-07-24',
            'bio' => 'Family Matriarch, passionate botanical gardener and watercolor painter.',
            'generation_level' => 1,
        ]);

        Partnership::create([
            'person_1_id' => $fmArthur->id,
            'person_2_id' => $fmEleanor->id,
            'status' => 'married',
            'marriage_date' => '1968-06-15',
        ]);

        // ==========================================
        // GENERATION LEVEL 2: Parents / Aunts / Uncles
        // ==========================================
        $uRobert = User::create([
            'name' => 'Robert Vance',
            'email' => 'parent@family.test',
            'password' => $defaultPassword,
            'generation_level' => 2,
            'is_active' => true,
        ]);

        $fmRobert = FamilyMember::create([
            'user_id' => $uRobert->id,
            'created_by_user_id' => $uArthur->id,
            'first_name' => 'Robert',
            'last_name' => 'Vance',
            'gender' => 'male',
            'birth_date' => '1970-04-18',
            'bio' => 'Senior Systems Architect and mountain climbing enthusiast.',
            'generation_level' => 2,
        ]);

        $fmSarah = FamilyMember::create([
            'user_id' => null,
            'created_by_user_id' => $uRobert->id,
            'first_name' => 'Sarah',
            'last_name' => 'Vance',
            'maiden_name' => 'Jenkins',
            'gender' => 'female',
            'birth_date' => '1972-09-05',
            'bio' => 'Dedicated pediatrician and local youth choir director.',
            'generation_level' => 2,
        ]);

        Partnership::create([
            'person_1_id' => $fmRobert->id,
            'person_2_id' => $fmSarah->id,
            'status' => 'married',
            'marriage_date' => '1994-09-10',
        ]);

        ParentChild::create(['parent_id' => $fmArthur->id, 'child_id' => $fmRobert->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmEleanor->id, 'child_id' => $fmRobert->id, 'relationship_type' => 'biological']);

        $uClara = User::create([
            'name' => 'Clara Vance',
            'email' => 'clara@family.test',
            'password' => $defaultPassword,
            'generation_level' => 2,
            'is_active' => true,
        ]);

        $fmClara = FamilyMember::create([
            'user_id' => $uClara->id,
            'created_by_user_id' => $uArthur->id,
            'first_name' => 'Clara',
            'last_name' => 'Vance',
            'gender' => 'female',
            'birth_date' => '1974-11-02',
            'bio' => 'University Professor of Comparative Literature.',
            'generation_level' => 2,
        ]);

        $fmDavid = FamilyMember::create([
            'user_id' => null,
            'created_by_user_id' => $uClara->id,
            'first_name' => 'David',
            'last_name' => 'Miller',
            'gender' => 'male',
            'birth_date' => '1973-02-14',
            'bio' => 'Structural Engineer and bridge designer.',
            'generation_level' => 2,
        ]);

        Partnership::create([
            'person_1_id' => $fmClara->id,
            'person_2_id' => $fmDavid->id,
            'status' => 'married',
            'marriage_date' => '1998-05-20',
        ]);

        ParentChild::create(['parent_id' => $fmArthur->id, 'child_id' => $fmClara->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmEleanor->id, 'child_id' => $fmClara->id, 'relationship_type' => 'biological']);

        $uThomas = User::create([
            'name' => 'Thomas Vance',
            'email' => 'thomas@family.test',
            'password' => $defaultPassword,
            'generation_level' => 2,
            'is_active' => true,
        ]);

        $fmThomas = FamilyMember::create([
            'user_id' => $uThomas->id,
            'created_by_user_id' => $uArthur->id,
            'first_name' => 'Thomas',
            'last_name' => 'Vance',
            'gender' => 'male',
            'birth_date' => '1978-08-30',
            'bio' => 'Executive Chef and bistro owner in Seattle.',
            'generation_level' => 2,
        ]);

        ParentChild::create(['parent_id' => $fmArthur->id, 'child_id' => $fmThomas->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmEleanor->id, 'child_id' => $fmThomas->id, 'relationship_type' => 'biological']);

        // ==========================================
        // GENERATION LEVEL 3: Children / Cousins
        // ==========================================
        $uJames = User::create([
            'name' => 'James Vance',
            'email' => 'child@family.test',
            'password' => $defaultPassword,
            'generation_level' => 3,
            'is_active' => true,
        ]);

        $fmJames = FamilyMember::create([
            'user_id' => $uJames->id,
            'created_by_user_id' => $uRobert->id,
            'first_name' => 'James',
            'last_name' => 'Vance',
            'gender' => 'male',
            'birth_date' => '1996-01-14',
            'bio' => 'AI Researcher and astrophotography hobbyist.',
            'generation_level' => 3,
        ]);

        $fmJessica = FamilyMember::create([
            'user_id' => null,
            'created_by_user_id' => $uJames->id,
            'first_name' => 'Jessica',
            'last_name' => 'Vance',
            'maiden_name' => 'Wong',
            'gender' => 'female',
            'birth_date' => '1997-06-22',
            'bio' => 'Product designer and ceramic artist.',
            'generation_level' => 3,
        ]);

        Partnership::create([
            'person_1_id' => $fmJames->id,
            'person_2_id' => $fmJessica->id,
            'status' => 'married',
            'marriage_date' => '2021-08-14',
        ]);

        ParentChild::create(['parent_id' => $fmRobert->id, 'child_id' => $fmJames->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmSarah->id, 'child_id' => $fmJames->id, 'relationship_type' => 'biological']);

        $uSophia = User::create([
            'name' => 'Sophia Vance',
            'email' => 'sophia@family.test',
            'password' => $defaultPassword,
            'generation_level' => 3,
            'is_active' => true,
        ]);

        $fmSophia = FamilyMember::create([
            'user_id' => $uSophia->id,
            'created_by_user_id' => $uRobert->id,
            'first_name' => 'Sophia',
            'last_name' => 'Vance',
            'gender' => 'female',
            'birth_date' => '1999-10-08',
            'bio' => 'Biomedical scientist focusing on genetics.',
            'generation_level' => 3,
        ]);

        ParentChild::create(['parent_id' => $fmRobert->id, 'child_id' => $fmSophia->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmSarah->id, 'child_id' => $fmSophia->id, 'relationship_type' => 'biological']);

        $uOliver = User::create([
            'name' => 'Oliver Miller',
            'email' => 'oliver@family.test',
            'password' => $defaultPassword,
            'generation_level' => 3,
            'is_active' => true,
        ]);

        $fmOliver = FamilyMember::create([
            'user_id' => $uOliver->id,
            'created_by_user_id' => $uClara->id,
            'first_name' => 'Oliver',
            'last_name' => 'Miller',
            'gender' => 'male',
            'birth_date' => '2001-03-17',
            'bio' => 'Environmental Data Analyst advocating for renewable energy.',
            'generation_level' => 3,
        ]);

        ParentChild::create(['parent_id' => $fmClara->id, 'child_id' => $fmOliver->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmDavid->id, 'child_id' => $fmOliver->id, 'relationship_type' => 'biological']);

        $uEmily = User::create([
            'name' => 'Emily Vance',
            'email' => 'emily@family.test',
            'password' => $defaultPassword,
            'generation_level' => 3,
            'is_active' => true,
        ]);

        $fmEmily = FamilyMember::create([
            'user_id' => $uEmily->id,
            'created_by_user_id' => $uThomas->id,
            'first_name' => 'Emily',
            'last_name' => 'Vance',
            'gender' => 'female',
            'birth_date' => '2004-12-05',
            'bio' => 'Graphic design student and illustrator.',
            'generation_level' => 3,
        ]);

        $fmRachel = FamilyMember::create([
            'user_id' => null,
            'created_by_user_id' => $uThomas->id,
            'first_name' => 'Rachel',
            'last_name' => 'Brooks',
            'gender' => 'female',
            'birth_date' => '1980-05-19',
            'bio' => 'Botanist and environmental researcher. Co-parent of Emily Vance.',
            'generation_level' => 2,
        ]);

        ParentChild::create(['parent_id' => $fmThomas->id, 'child_id' => $fmEmily->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmRachel->id, 'child_id' => $fmEmily->id, 'relationship_type' => 'biological']);

        // ==========================================
        // GENERATION LEVEL 4: Great-Grandchildren
        // ==========================================
        $uLucas = User::create([
            'name' => 'Lucas Vance',
            'email' => 'greatchild@family.test',
            'password' => $defaultPassword,
            'generation_level' => 4,
            'is_active' => true,
        ]);

        $fmLucas = FamilyMember::create([
            'user_id' => $uLucas->id,
            'created_by_user_id' => $uJames->id,
            'first_name' => 'Lucas',
            'last_name' => 'Vance',
            'gender' => 'male',
            'birth_date' => '2022-04-10',
            'bio' => 'Curious 4th generation toddler who loves building blocks and dinosaurs.',
            'generation_level' => 4,
        ]);

        ParentChild::create(['parent_id' => $fmJames->id, 'child_id' => $fmLucas->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmJessica->id, 'child_id' => $fmLucas->id, 'relationship_type' => 'biological']);

        $uChloe = User::create([
            'name' => 'Chloe Vance',
            'email' => 'chloe@family.test',
            'password' => $defaultPassword,
            'generation_level' => 4,
            'is_active' => true,
        ]);

        $fmChloe = FamilyMember::create([
            'user_id' => $uChloe->id,
            'created_by_user_id' => $uJames->id,
            'first_name' => 'Chloe',
            'last_name' => 'Vance',
            'gender' => 'female',
            'birth_date' => '2024-02-19',
            'bio' => 'Happy baby girl with bright blue eyes.',
            'generation_level' => 4,
        ]);

        ParentChild::create(['parent_id' => $fmJames->id, 'child_id' => $fmChloe->id, 'relationship_type' => 'biological']);
        ParentChild::create(['parent_id' => $fmJessica->id, 'child_id' => $fmChloe->id, 'relationship_type' => 'biological']);

        $uEthan = User::create([
            'name' => 'Ethan Miller',
            'email' => 'ethan@family.test',
            'password' => $defaultPassword,
            'generation_level' => 4,
            'is_active' => true,
        ]);

        $fmEthan = FamilyMember::create([
            'user_id' => $uEthan->id,
            'created_by_user_id' => $uOliver->id,
            'first_name' => 'Ethan',
            'last_name' => 'Miller',
            'gender' => 'male',
            'birth_date' => '2023-09-01',
            'bio' => 'Loves listening to storybooks and playing outside.',
            'generation_level' => 4,
        ]);

        ParentChild::create(['parent_id' => $fmOliver->id, 'child_id' => $fmEthan->id, 'relationship_type' => 'biological']);
    }
}

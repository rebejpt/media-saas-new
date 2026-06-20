<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════════════════
        //  1. SUPER ADMIN
        // ═══════════════════════════════════════════════════
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@mediasaas.com',
            'phone' => '+257 79 000 000',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'is_super_admin' => true,    // ⭐ Clé
            'is_protected' => true,      // ⭐ Protégé
            'status' => 'active',
            'storage_limit' => 99999999999999,
        ]);

        // ═══════════════════════════════════════════════════
        // 📸 2. PHOTOGRAPHE (OWNER)
        // ═══════════════════════════════════════════════════
        $photographe = User::create([
            'name' => 'Samuel Guylain',
            'email' => 'samuel@mediasaas.com',
            'phone' => '+257 79 123 456',
            'password' => Hash::make('password123'),
            'role' => 'pro',
            'is_super_admin' => false,
            'is_protected' => false,
            'status' => 'active',
            'storage_limit' => 536870912000, // 500GB
        ]);

        // ═══════════════════════════════════════════════════
        // 👥 3. ASSISTANT (Membre d'équipe)
        // ═══════════════════════════════════════════════════
        $assistant = User::create([
            'name' => 'Jean Assistant',
            'email' => 'jean@mediasaas.com',
            'phone' => '+257 79 789 012',
            'password' => Hash::make('password123'),
            'role' => 'pro',
            'is_super_admin' => false,
            'is_protected' => false,
            'status' => 'active',
            'storage_limit' => 107374182400, // 100GB
        ]);

        // ═══════════════════════════════════════════════════
        // 👤 4. CLIENT (Externe)
        // ═══════════════════════════════════════════════════
        User::create([
            'name' => 'Client Test',
            'email' => 'client@example.com',
            'phone' => '+257 79 456 789',
            'password' => Hash::make('password123'),
            'role' => 'client',
            'is_super_admin' => false,
            'is_protected' => false,
            'status' => 'active',
            'storage_limit' => 10737418240, // 10GB
        ]);

        // ═══════════════════════════════════════════════════
        // 🔗 CRÉER L'ÉQUIPE POUR LE PHOTOGRAPHE
        // ═══════════════════════════════════════════════════
        $team = \App\Models\Team::create([
            'owner_id' => $photographe->id,
            'name' => 'Studio Guylain',
            'slug' => 'studio-guylain',
            'max_members' => 5,
            'storage_limit' => 536870912000,
        ]);

        // Ajouter le photographe comme OWNER
        \App\Models\TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $photographe->id,
            'role' => 'owner',
            'invited_by' => $photographe->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);

        // Ajouter l'assistant comme MEMBER
        \App\Models\TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $assistant->id,
            'role' => 'member',
            'invited_by' => $photographe->id,
            'status' => 'active',
            'joined_at' => now(),
        ]);

        // Notification settings par défaut pour tous
        foreach (User::all() as $user) {
            $user->notificationSetting()->create([]);
        }
    }
}
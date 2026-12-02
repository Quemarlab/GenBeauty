<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_cannot_create_an_admin_account(): void
    {
        $this->seed();
        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $this->actingAs($manager);

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Sneaky', 'email' => 'sneaky@example.com', 'password' => 'a-long-password-1', 'roles' => [Role::findByName('admin')->id]])
            ->call('create');

        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }

    public function test_manager_can_create_an_artist_account(): void
    {
        $this->seed();
        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $this->actingAs($manager);

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Chloe Artist', 'email' => 'chloe@example.com', 'password' => 'a-long-password-1', 'roles' => [Role::findByName('artist')->id]])
            ->call('create')->assertHasNoFormErrors();

        $u = User::where('email', 'chloe@example.com')->firstOrFail();
        $this->assertTrue($u->hasRole('artist'));
        $this->assertNotSame('a-long-password-1', $u->password); // hashed
    }
}

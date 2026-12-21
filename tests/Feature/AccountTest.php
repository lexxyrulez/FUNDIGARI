<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function form(array $changes = []): array
    {
        return $changes + ['name' => 'Mama Neema', 'organisation' => 'Neema', 'phone' => '0712345678', 'password' => 'siri123', 'password_confirmation' => 'siri123'];
    }

    public function test_someone_registers_with_a_phone_number_written_in_any_common_way(): void
    {
        $this->post('/register', $this->form(['phone' => '+255 712 345 678']))->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['phone' => '0712345678', 'is_admin' => false]);
    }

    public function test_nobody_can_register_as_an_admin(): void
    {
        $this->post('/register', $this->form(['is_admin' => 1]));

        $this->assertFalse(User::sole()->is_admin);
    }

    public function test_a_wrong_number_or_a_used_number_is_refused(): void
    {
        User::factory()->create(['phone' => '0712345678']);

        foreach (['0212345678', '0712 345 678'] as $phone) {
            $this->post('/register', $this->form(['phone' => $phone]))->assertSessionHasErrors('phone');
        }
    }

    public function test_signing_in_needs_the_right_password(): void
    {
        User::factory()->create(['phone' => '0754000111', 'password' => 'siri123']);

        $this->post('/login', ['phone' => '0754000111', 'password' => 'wrong'])->assertSessionHasErrors('phone');
        $this->assertGuest();
        $this->post('/login', ['phone' => '255754000111', 'password' => 'siri123'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_an_account_is_deleted_only_with_its_password(): void
    {
        $user = User::factory()->create(['password' => 'siri123']);

        $this->actingAs($user)->delete('/account', ['delete_password' => 'wrong'])->assertSessionHasErrors('delete_password');
        $this->assertModelExists($user);
        $this->actingAs($user)->delete('/account', ['delete_password' => 'siri123'])->assertRedirect(route('home'));
        $this->assertModelMissing($user);
    }

    public function test_the_admin_pages_do_not_exist_for_others(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertNotFound();
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
    }

    public function test_the_admin_can_block_an_account_and_give_a_new_password(): void
    {
        $person = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch(route('admin.users.password', $person))->assertSessionHas('new_password');
        $this->actingAs($admin)->patch(route('admin.users.suspend', $person));
        $this->actingAs($admin)->patch(route('admin.users.suspend', $admin))->assertForbidden();
        $this->actingAs($person->fresh())->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_the_console_command_makes_an_admin(): void
    {
        $user = User::factory()->create(['phone' => '0712345678']);

        $this->artisan('app:admin', ['phone' => '255712345678'])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
        $this->artisan('app:admin', ['phone' => '0799999999'])->assertFailed();
    }
}

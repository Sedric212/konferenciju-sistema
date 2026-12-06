<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ConferenceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function account(string $role): User
    {
        return User::where('email', $role.'@example.com')->firstOrFail();
    }

    public function test_guests_are_redirected_and_role_boundaries_are_enforced(): void
    {
        foreach (['client', 'employee', 'admin'] as $section) {
            $this->get('/'.$section)->assertRedirect('/login');
        }
        $this->post('/admin/conferences', [])->assertRedirect('/login');
        foreach (['client', 'employee', 'admin'] as $role) {
            $this->actingAs($this->account($role));
            $this->get('/'.$role)->assertOk();
            $home = $this->get('/')->assertOk();
            $home->assertSee('href="'.route($role.'.index').'"', false);
            foreach (array_diff(['client', 'employee', 'admin'], [$role]) as $other) {
                $this->get('/'.$other)->assertForbidden();
                $home->assertDontSee('href="'.route($other.'.index').'"', false);
            }
        }
        $this->actingAs($this->account('employee'));
        $this->post('/admin/conferences', [])->assertForbidden();
        $this->put('/admin/conferences/1', [])->assertForbidden();
        $this->delete('/admin/conferences/1')->assertForbidden();
        $this->put('/admin/users/1', [])->assertForbidden();
        $this->post('/client/conferences/1/registrations')->assertForbidden();
    }

    public function test_registration_always_assigns_client_and_hashes_password(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', [
            'name' => 'New', 'last_name' => 'User', 'email' => 'new@example.com',
            'password' => 'Password123!', 'password_confirmation' => 'Password123!',
            'role' => 'admin', 'roles' => [1],
        ])->assertRedirect('/client');
        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(['client'], $user->roles->pluck('name')->all());
        $this->assertTrue(Hash::check('Password123!', $user->password));
        $this->get('/admin')->assertForbidden();
    }

    public function test_registration_validation_rejects_duplicate_email_and_bad_password(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'last_name', 'email', 'password']);
        $this->post('/register', [
            'name' => 'New', 'last_name' => 'User', 'email' => 'client@example.com',
            'password' => 'short', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
        $this->assertDatabaseCount('users', 3);
        $this->assertGuest();
    }

    public function test_login_logout_and_failed_login(): void
    {
        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => 'client@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => 'client@example.com', 'password' => 'Slaptazodis123!'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($this->account('client'));
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/client')->assertRedirect('/login');
    }

    public function test_login_attempts_are_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'client@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => 'client@example.com', 'password' => 'wrong'])
            ->assertStatus(429);
    }

    public function test_registration_is_unique_and_visible_to_employee(): void
    {
        $client = $this->account('client');
        $this->actingAs($client);
        $this->get('/client')->assertOk()->assertSee(__('messages.conference_web_title'))
            ->assertDontSee(__('messages.conference_archive_title'));
        $this->get('/client/conferences/3')->assertNotFound();
        $this->post('/client/conferences/3/registrations')->assertNotFound();
        for ($i = 0; $i < 2; $i++) {
            $this->post('/client/conferences/1/registrations')->assertRedirect('/client/conferences/1');
        }
        $this->assertDatabaseCount('users_conferences', 1);
        $this->assertSame([1], $client->conferences()->pluck('conferences.id')->all());
        $this->get('/client/conferences/1')->assertSee(__('messages.registered'));
        $this->actingAs($this->account('employee'));
        $this->get('/employee')->assertSee(__('messages.conference_archive_title'));
        $this->get('/employee/conferences/1')->assertOk()->assertSee('client@example.com')->assertSee($client->last_name);
        $this->get('/employee/conferences/2')->assertSee(__('messages.no_participants'));
        $this->get('/employee/conferences/999')->assertNotFound();
    }

    public function test_admin_crud_validation_and_deletion_guard(): void
    {
        $this->actingAs($this->account('admin'));
        $data = Conference::factory()->make(['title' => 'Test conference'])->only([
            'title', 'description', 'speaker', 'date', 'time', 'address',
        ]);
        $this->get('/admin/conferences/create')->assertOk();
        $this->post('/admin/conferences', [])->assertSessionHasErrors(array_keys($data));
        $this->post('/admin/conferences', $data)->assertRedirect('/admin/conferences');
        $conference = Conference::where('title', 'Test conference')->firstOrFail();
        $this->get('/admin/conferences/'.$conference->id.'/edit')->assertOk()->assertSee('Test conference');
        $this->put('/admin/conferences/'.$conference->id, array_merge($data, ['address' => 'Kaunas']))->assertRedirect();
        $this->assertDatabaseHas('conferences', ['id' => $conference->id, 'address' => 'Kaunas']);
        $conference->participants()->attach($this->account('client')->id);
        $this->delete('/admin/conferences/3')->assertForbidden();
        $this->delete('/admin/conferences/'.$conference->id)->assertRedirect();
        $this->assertDatabaseMissing('conferences', ['id' => $conference->id]);
        $this->assertDatabaseMissing('users_conferences', ['conference_id' => $conference->id]);
    }

    public function test_admin_can_only_edit_user_name_fields(): void
    {
        $client = $this->account('client');
        $this->actingAs($this->account('admin'));
        $this->get('/admin/users')->assertOk()->assertSee('client@example.com');
        $this->get('/admin/users/'.$client->id.'/edit')->assertOk();
        $this->put('/admin/users/'.$client->id, [])->assertSessionHasErrors(['name', 'last_name']);
        $this->put('/admin/users/'.$client->id, [
            'name' => 'Updated', 'last_name' => 'Surname', 'email' => 'other@example.com',
            'password' => 'changed', 'role' => 'admin',
        ])->assertRedirect('/admin/users');
        $client->refresh();
        $this->assertSame('Updated', $client->name);
        $this->assertSame('client@example.com', $client->email);
        $this->assertTrue(Hash::check('Slaptazodis123!', $client->password));
        $this->assertSame(['client'], $client->roles->pluck('name')->all());
    }

    public function test_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('roles', 3);
        $this->assertDatabaseCount('users_roles', 3);
        $this->assertDatabaseCount('conferences', 3);
    }
}

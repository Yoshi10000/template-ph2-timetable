<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
    }

    public function test_guest_redirects(): void
    {
        foreach (['/entries', '/entries/create', '/courses'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
        $this->post('/entries')->assertRedirect('/login');
        $this->delete('/entries/1')->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_registration_errors(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register')->assertSessionHasErrors([
            'name' => '名前を入力してください',
            'email' => 'メールアドレスを入力してください',
            'password' => 'パスワードは8文字以上で入力してください',
        ]);

        $this->post('/register', ['email' => 'invalid'])->assertSessionHasErrors([
            'email' => 'メールアドレスの形式で入力してください',
        ]);

        $user = User::factory()->create();
        $this->from('/register')->post('/register', [
            'name' => '学生',
            'email' => $user->email,
            'password' => '1234567',
            'password_confirmation' => '12345678',
        ])->assertRedirect('/register')->assertSessionHasErrors([
            'email' => 'このメールアドレスはすでに登録されています',
            'password' => 'パスワードは8文字以上で入力してください',
        ])->assertSessionHasInput('name', '学生')->assertSessionHasInput('email', $user->email)
            ->assertSessionMissing('_old_input.password')->assertSessionMissing('_old_input.password_confirmation');
        $this->get('/register')->assertSee('確認用パスワードと一致しません');
        $this->assertGuest();
    }

    public function test_register_logout_and_login(): void
    {
        $credentials = ['email' => 'student@example.test', 'password' => 'password123'];
        $this->post('/register', $credentials + [
            'name' => '学生',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/entries');

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/entries')->assertRedirect('/login');

        $this->from('/login')->post('/login', ['password' => 'wrong'] + $credentials)
            ->assertRedirect('/login')->assertSessionHasErrors(['email' => 'メールアドレスかパスワードが違います'])
            ->assertSessionMissing('_old_input.password');
        $this->get('/login')->assertSee($credentials['email']);
        $this->post('/login', $credentials)->assertRedirect('/entries');
        $this->assertAuthenticatedAs($user);
    }
}

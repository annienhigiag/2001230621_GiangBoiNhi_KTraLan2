<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** 1. Test đăng nhập thành công */
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('articles.index'));
    }

    /** 2. Test đăng nhập thất bại khi sai mật khẩu */
    public function test_user_cannot_login_with_incorrect_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /** 3. Test truy cập route bảo vệ trả 302 -> redirect đến /login */
    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/articles/create');

        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }
}

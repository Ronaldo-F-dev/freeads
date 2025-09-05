<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use Tests\TestCase;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_email_invalide_est_rejeté()
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'awademeronald@gmail.com',
            'password' => 'password',
            //'password_confirmation' => 'password',
        ];

        $this->post('/register', $userData)
             ->assertStatus(302);
    }

    public function test_un_email_déjà_utilisé_est_rejeté()
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'number' => "22999653843",
            //'password_confirmation' => 'password',
        ];
        User::factory()->create($userData);
        $this->post('/register', $userData)
             ->assertStatus(302); 
    }

    public function can_register_a_new_user()
        {
            $userData = [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ];
            $response = $this->post('/register', $userData);

            $response->assertRedirect('/home');
            $this->assertDatabaseHas('users', [
                'email' => 'john.doe@example.com',
                'name' => 'John Doe',
            ]);
            $this->assertAuthenticated();
        }

    public function test_register_page_can_be_loaded(){
        $response = $this->get('/register');
        $response->assertSuccessful();

    }

    public function test_login_page_can_be_loaded(){
        $response = $this->get('/profil');
        $response->assertSuccessful();

    }

    public function test_ads_detail_page_can_be_loaded(){
        $response = $this->get('/ads/1/detail');
        $response->assertSuccessful();

    }

    public function test_user_can_be_deleted(){
        $userData = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];
        $response = $this->post('/register', $userData);

        //$response->assertRedirect('/');
        $this->assertDatabaseHas('users', [
            'email' => 'yemalin1.agbangla@example.com',
            'name' => 'Modeste',
        ]);
        $this->assertAuthenticated();
        $response = $this->delete('/profil/3');
        $response->assertSuccessful();

    }


}

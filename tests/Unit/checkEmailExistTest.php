<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\TestCase;

class checkEmailExistTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        
        $userData = [
            'name' => 'John Doe',
            'email' => 'email-invalide',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

       
    }
}

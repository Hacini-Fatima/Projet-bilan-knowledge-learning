<?php

namespace App\Tests\Unit;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class EmailVerificationTest extends TestCase
{
    // Verifying a user sets isVerified to true
    public function testUserBecomesVerified(): void
    {
        $user = new User();
        $user->setEmail('verify@example.com');
        $user->setIsVerified(false);

        $this->assertFalse($user->isVerified());

        $user->setIsVerified(true);
        $this->assertTrue($user->isVerified());
    }
}
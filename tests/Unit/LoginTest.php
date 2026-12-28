<?php

namespace App\Tests\Unit;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
    // The user identifier is the email
    public function testUserIdentifierIsEmail(): void
    {
        $user = new User();
        $user->setEmail('login@example.com');

        $this->assertSame('login@example.com', $user->getUserIdentifier());
    }
}
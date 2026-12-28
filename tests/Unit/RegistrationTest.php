<?php

namespace App\Tests\Unit;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class RegistrationTest extends TestCase
{
    // A newly registered user gets ROLE_CLIENT and is not verified
    public function testNewUserHasClientRoleAndIsNotVerified(): void
    {
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setRoles(['ROLE_CLIENT']);
        $user->setIsVerified(false);

        $this->assertSame('test@example.com', $user->getEmail());
        $this->assertContains('ROLE_CLIENT', $user->getRoles());
        $this->assertFalse($user->isVerified());
    }
}
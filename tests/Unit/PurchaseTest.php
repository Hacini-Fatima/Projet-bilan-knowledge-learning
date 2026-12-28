<?php

namespace App\Tests\Unit;

use App\Entity\Purchase;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

class PurchaseTest extends TestCase
{
    // Purchase total and status flow
    public function testPurchaseTotalAndStatus(): void
    {
        $user = new User();
        $user->setEmail('buyer@example.com');

        $purchase = new Purchase();
        $purchase->setUser($user);
        $purchase->setStatus('pending');
        $purchase->setTotal(5000);
        $purchase->setCreatedAt(new \DateTimeImmutable());

        $this->assertSame(5000, $purchase->getTotal());
        $this->assertSame('pending', $purchase->getStatus());

        $purchase->setStatus('paid');
        $this->assertSame('paid', $purchase->getStatus());
    }
}
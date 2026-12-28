<?php

namespace App\Tests\Unit;

use App\Entity\Cursus;
use App\Entity\PurchaseItem;
use PHPUnit\Framework\TestCase;

class RepositoryTest extends TestCase
{
    // Functional test: purchase item links to a cursus
    public function testPurchaseItemLinksToCursus(): void
    {
        $cursus = new Cursus();
        $cursus->setTitle('Guitare');
        $cursus->setPrice(5000);

        $item = new PurchaseItem();
        $item->setItemType('cursus');
        $item->setUnitPrice(5000);
        $item->setCursus($cursus);

        $this->assertSame('cursus', $item->getItemType());
        $this->assertSame($cursus, $item->getCursus());
        $this->assertSame(5000, $item->getUnitPrice());
    }

    // Security test: a purchase item has no purchase by default (no leak)
    public function testPurchaseItemHasNoPurchaseByDefault(): void
    {
        $item = new PurchaseItem();

        $this->assertNull($item->getPurchase());
        $this->assertNull($item->getCursus());
        $this->assertNull($item->getLesson());
    }
}
<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseBehaviorTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const NORMAL = '+5 Dexterity Vest';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;
    private const SULFURAS_QUALITY = 80;

    private function updateOnce(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();

        return $item;
    }



    public function testNormalItemLosesOneQualityBeforeSellDate(): void
    {
        $item = $this->updateOnce(new Item(self::NORMAL, 10, 20));

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemLosesTwoQualityOnceSellDateHasPassed(): void
    {
        $item = $this->updateOnce(new Item(self::NORMAL, 0, 20));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemLosesTwoQualityWhenSellInAlreadyNegative(): void
    {
        $item = $this->updateOnce(new Item(self::NORMAL, -5, 20));

        $this->assertSame(-6, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemQualityIsNeverNegative(): void
    {
        $item = $this->updateOnce(new Item(self::NORMAL, 10, self::MIN_QUALITY));

        $this->assertSame(self::MIN_QUALITY, $item->quality);
    }

    public function testNormalItemQualityStopsAtZeroWhenDropIsTwo(): void
    {
        $item = $this->updateOnce(new Item(self::NORMAL, 0, 1));

        $this->assertSame(self::MIN_QUALITY, $item->quality);
    }

    // ---------- Aged Brie ----------

    public function testAgedBrieGainsOneQualityBeforeSellDate(): void
    {
        $item = $this->updateOnce(new Item(self::AGED_BRIE, 5, 10));

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(11, $item->quality);
    }

    public function testAgedBrieGainsTwoQualityOnceSellDateHasPassed(): void
    {
        $item = $this->updateOnce(new Item(self::AGED_BRIE, 0, 10));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(12, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsMax(): void
    {
        $item = $this->updateOnce(new Item(self::AGED_BRIE, 5, self::MAX_QUALITY));

        $this->assertSame(self::MAX_QUALITY, $item->quality);
    }

    public function testAgedBrieQualityStopsAtMaxWhenGainIsTwo(): void
    {
        $item = $this->updateOnce(new Item(self::AGED_BRIE, 0, 49));

        $this->assertSame(self::MAX_QUALITY, $item->quality);
    }

    // ---------- Sulfuras ----------

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->updateOnce(new Item(self::SULFURAS, 0, self::SULFURAS_QUALITY));

        $this->assertSame(0, $item->sellIn);
        $this->assertSame(self::SULFURAS_QUALITY, $item->quality);
    }

    public function testSulfurasNeverChangesWithNegativeSellIn(): void
    {
        $item = $this->updateOnce(new Item(self::SULFURAS, -1, self::SULFURAS_QUALITY));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(self::SULFURAS_QUALITY, $item->quality);
    }


    public function testBackstageGainsOneQualityWhenMoreThanTenDaysLeft(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 11, 20));

        $this->assertSame(10, $item->sellIn);
        $this->assertSame(21, $item->quality);
    }

    public function testBackstageGainsTwoQualityWhenTenDaysLeft(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 10, 20));

        $this->assertSame(22, $item->quality);
    }

    public function testBackstageGainsTwoQualityWhenSixDaysLeft(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 6, 20));

        $this->assertSame(22, $item->quality);
    }

    public function testBackstageGainsThreeQualityWhenFiveDaysLeft(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 5, 20));

        $this->assertSame(23, $item->quality);
    }

    public function testBackstageGainsThreeQualityWhenOneDayLeft(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 1, 20));

        $this->assertSame(0, $item->sellIn);
        $this->assertSame(23, $item->quality);
    }

    public function testBackstageDropsToZeroOnceConcertHasPassed(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 0, 30));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(self::MIN_QUALITY, $item->quality);
    }

    public function testBackstageStaysAtZeroWhenConcertAlreadyPassed(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, -3, self::MIN_QUALITY));

        $this->assertSame(self::MIN_QUALITY, $item->quality);
    }

    public function testBackstageQualityStopsAtMaxWhenGainIsTwo(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 10, 49));

        $this->assertSame(self::MAX_QUALITY, $item->quality);
    }

    public function testBackstageQualityStopsAtMaxWhenGainIsThree(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 5, 48));

        $this->assertSame(self::MAX_QUALITY, $item->quality);
    }

    public function testBackstageQualityStaysAtMaxWhenAlreadyAtMax(): void
    {
        $item = $this->updateOnce(new Item(self::BACKSTAGE, 5, self::MAX_QUALITY));

        $this->assertSame(self::MAX_QUALITY, $item->quality);
    }

    // ---------- Plusieurs articles et plusieurs jours ----------

    public function testEachItemOfTheListIsUpdated(): void
    {
        $normal = new Item(self::NORMAL, 10, 20);
        $brie = new Item(self::AGED_BRIE, 2, 0);
        $sulfuras = new Item(self::SULFURAS, 0, self::SULFURAS_QUALITY);

        (new GildedRose([$normal, $brie, $sulfuras]))->updateQuality();

        $this->assertSame([9, 19], [$normal->sellIn, $normal->quality]);
        $this->assertSame([1, 1], [$brie->sellIn, $brie->quality]);
        $this->assertSame([0, self::SULFURAS_QUALITY], [$sulfuras->sellIn, $sulfuras->quality]);
    }

    public function testNormalItemOverThreeDays(): void
    {
        $item = new Item(self::NORMAL, 1, 5);
        $gildedRose = new GildedRose([$item]);

        $gildedRose->updateQuality();
        $gildedRose->updateQuality();
        $gildedRose->updateQuality();

        $this->assertSame(-2, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testEmptyListDoesNothing(): void
    {
        $gildedRose = new GildedRose([]);
        $gildedRose->updateQuality();

        $this->addToAssertionCount(1);
    }



    public function testConjuredItemCurrentlyDegradesLikeANormalItem(): void
    {

        $item = $this->updateOnce(new Item('Conjured Mana Cake', 3, 6));

        $this->assertSame(2, $item->sellIn);
        $this->assertSame(5, $item->quality);
    }
}
<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_PREFIX = 'Conjured';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;
    private const QUALITY_STEP = 1;
    private const CONJURED_QUALITY_STEP = 2; // 2 fois plus vite qu'un article normal
    private const SELL_IN_STEP = 1;
    private const EXPIRED_SELL_IN = 0;
    private const BACKSTAGE_DOUBLE_INCREASE_SELL_IN = 11;
    private const BACKSTAGE_TRIPLE_INCREASE_SELL_IN = 6;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if ($item->name === self::SULFURAS) {
                continue;
            }

            $this->updateQualityBeforeSellIn($item);

            $item->sellIn = $item->sellIn - self::SELL_IN_STEP;

            if ($item->sellIn < self::EXPIRED_SELL_IN) {
                $this->updateQualityAfterExpiration($item);
            }
        }
    }

    private function updateQualityBeforeSellIn(Item $item): void
    {
        if ($item->name === self::AGED_BRIE) {
            $this->increaseQuality($item);
            return;
        }

        if ($item->name === self::BACKSTAGE_PASSES) {
            $this->increaseQuality($item);

            if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_SELL_IN) {
                $this->increaseQuality($item);
            }
            if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_SELL_IN) {
                $this->increaseQuality($item);
            }
            return;
        }

        $this->decreaseQuality($item, $this->degradationStep($item));
    }

    private function updateQualityAfterExpiration(Item $item): void
    {
        if ($item->name === self::AGED_BRIE) {
            $this->increaseQuality($item);
            return;
        }

        if ($item->name === self::BACKSTAGE_PASSES) {
            $item->quality = self::MIN_QUALITY;
            return;
        }

        $this->decreaseQuality($item, $this->degradationStep($item));
    }

    private function degradationStep(Item $item): int
    {
        return $this->isConjured($item)
            ? self::CONJURED_QUALITY_STEP
            : self::QUALITY_STEP;
    }

    private function isConjured(Item $item): bool
    {
        return str_starts_with($item->name, self::CONJURED_PREFIX);
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + self::QUALITY_STEP;
        }
    }

    private function decreaseQuality(Item $item, int $step): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $step);
        }
    }
}
<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;
    private const QUALITY_STEP = 1;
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
            if ($item->name != self::AGED_BRIE and $item->name != self::BACKSTAGE_PASSES) {
                if ($item->quality > self::MIN_QUALITY) {
                    if ($item->name != self::SULFURAS) {
                        $item->quality = $item->quality - self::QUALITY_STEP;
                    }
                }
            } else {
                if ($item->quality < self::MAX_QUALITY) {
                    $item->quality = $item->quality + self::QUALITY_STEP;
                    if ($item->name == self::BACKSTAGE_PASSES) {
                        if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_SELL_IN) {
                            if ($item->quality < self::MAX_QUALITY) {
                                $item->quality = $item->quality + self::QUALITY_STEP;
                            }
                        }
                        if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_SELL_IN) {
                            if ($item->quality < self::MAX_QUALITY) {
                                $item->quality = $item->quality + self::QUALITY_STEP;
                            }
                        }
                    }
                }
            }

            if ($item->name != self::SULFURAS) {
                $item->sellIn = $item->sellIn - self::SELL_IN_STEP;
            }

            if ($item->sellIn < self::EXPIRED_SELL_IN) {
                if ($item->name != self::AGED_BRIE) {
                    if ($item->name != self::BACKSTAGE_PASSES) {
                        if ($item->quality > self::MIN_QUALITY) {
                            if ($item->name != self::SULFURAS) {
                                $item->quality = $item->quality - self::QUALITY_STEP;
                            }
                        }
                    } else {
                        $item->quality = $item->quality - $item->quality;
                    }
                } else {
                    if ($item->quality < self::MAX_QUALITY) {
                        $item->quality = $item->quality + self::QUALITY_STEP;
                    }
                }
            }
        }
    }
}
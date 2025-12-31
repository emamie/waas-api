<?php

namespace Emamie\Trader\Tests\Feature;

use Emamie\Trader\Models\Trade;
use Emamie\Trader\Enums\TradeStatusEnum;
use Emamie\Trader\Enums\TradeTypeEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TradeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test creating a trade
     */
    public function test_can_create_trade(): void
    {
        $trade = Trade::create([
            'user_id' => '550e8400-e29b-41d4-a716-446655440000',
            'symbol' => 'BTC/USD',
            'type' => TradeTypeEnum::Buy(),
            'status' => TradeStatusEnum::Pending(),
            'quantity' => 0.5,
            'price' => 50000.00,
            'total_amount' => 25000.00,
            'fee' => 10.00,
        ]);

        $this->assertDatabaseHas('trader_trades', [
            'symbol' => 'BTC/USD',
            'quantity' => 0.5,
            'price' => 50000.00,
        ]);

        $this->assertInstanceOf(Trade::class, $trade);
        $this->assertEquals('BTC/USD', $trade->symbol);
    }

    /**
     * Test trade enum values
     */
    public function test_trade_enum_values(): void
    {
        $status = TradeStatusEnum::Active();
        $this->assertEquals(2, $status->value);
        $this->assertEquals('Active', $status->key);
        $this->assertEquals('فعال', $status->title_fa);

        $type = TradeTypeEnum::Buy();
        $this->assertEquals(1, $type->value);
        $this->assertEquals('Buy', $type->key);
        $this->assertEquals('خرید', $type->title_fa);
    }
}


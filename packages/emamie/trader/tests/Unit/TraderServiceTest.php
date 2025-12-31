<?php

namespace Emamie\Trader\Tests\Unit;

use Emamie\Trader\Services\TraderService;
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;
use Mockery;
use Tests\TestCase;

class TraderServiceTest extends TestCase
{
    /**
     * Test calculate total amount
     */
    public function test_calculate_total_amount(): void
    {
        $repository = Mockery::mock(TraderRepositoryInterface::class);
        $service = new TraderService($repository);

        $total = $service->calculateTotalAmount(0.5, 50000.00, 10.00);
        $this->assertEquals(25010.00, $total);
    }
}


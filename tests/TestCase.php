<?php

declare(strict_types=1);

namespace Serhii\Tests;

use Override;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;
use Serhii\Ago\TimeAgo;

class TestCase extends PHPUnitTestCase
{
    #[Override]
    public function tearDown(): void
    {
        TimeAgo::reconfigure();
        parent::tearDown();
    }
}

<?php

namespace Tests;

use App\Services\DataMaskingService;
use PHPUnit\Framework\TestCase;

class DataMaskingServiceTest extends TestCase
{
    public function testMaskPhoneAndNationalId(): void
    {
        $this->assertSame('091****678', DataMaskingService::maskPhone('0912345678'));
        $this->assertSame('********1234', DataMaskingService::maskNationalId('094204001234'));
    }
}

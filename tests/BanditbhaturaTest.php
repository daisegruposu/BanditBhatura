<?php
/**
 * Tests for BanditBhatura
 */

use PHPUnit\Framework\TestCase;
use Banditbhatura\Banditbhatura;

class BanditbhaturaTest extends TestCase {
    private Banditbhatura $instance;

    protected function setUp(): void {
        $this->instance = new Banditbhatura(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Banditbhatura::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

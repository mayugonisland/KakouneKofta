<?php
/**
 * Tests for KakouneKofta
 */

use PHPUnit\Framework\TestCase;
use Kakounekofta\Kakounekofta;

class KakounekoftaTest extends TestCase {
    private Kakounekofta $instance;

    protected function setUp(): void {
        $this->instance = new Kakounekofta(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Kakounekofta::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

<?php
/**
 * Tests for SemgrepSambar
 */

use PHPUnit\Framework\TestCase;
use Semgrepsambar\Semgrepsambar;

class SemgrepsambarTest extends TestCase {
    private Semgrepsambar $instance;

    protected function setUp(): void {
        $this->instance = new Semgrepsambar(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Semgrepsambar::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase{

    public function testcalcul(): void{
        $remise = new Remise();
        $this->assertEquals(10, $remise->calcul(100));
        $this->assertEquals(0, $remise->calcul(0));
    }
}

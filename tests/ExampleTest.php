<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use App\Example;

class ExampleTest extends TestCase
{
    public function testProductFunction(): void
    {
        // instantiate the class
        $myTest = new Example();

        // test if the constructor worked
        $this->assertInstanceOf(Example::class, $myTest);

        // call the method and assert results
        $test = $myTest->sayHello();
        $this->assertEquals('Hello World', $test);
        $this->assertIsString($test);
    }
}

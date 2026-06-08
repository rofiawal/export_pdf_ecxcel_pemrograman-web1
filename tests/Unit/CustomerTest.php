<?php

namespace Tests\Unit;

use App\Models\Customer;
use PHPUnit\Framework\TestCase;

class CustomerTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $customer = new Customer([
            'first_name' => 'Fran',
            'last_name' => 'Futros',
            'email' => 'fran.futros@example.com'
        ]);

        $this->assertEquals('Fran Futros', $customer->FullName());
    }
}

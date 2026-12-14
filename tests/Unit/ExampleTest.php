<?php

namespace Tests\Unit;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_business_contact_uses_a_canonical_email(): void
    {
        $this->assertNotSame('', config('business.contact.email'));
        $this->assertNotSame('hello@ketutbali.com', config('business.contact.email'));
    }
}

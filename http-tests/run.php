<?php

declare(strict_types=1);

namespace HttpTests;

require_once __DIR__ . '/HttpTestCase.php';

class ExampleHttpTest extends HttpTestCase
{
    public function testHomePage(): void
    {
        $response = $this->get('/');

        assert($response['status'] === 200, 'Expected status 200');
    }
}

// Run tests
$test = new ExampleHttpTest();
$test->testHomePage();

echo "All HTTP tests passed!\n";

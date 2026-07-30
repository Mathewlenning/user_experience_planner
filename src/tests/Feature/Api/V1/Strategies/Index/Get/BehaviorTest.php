<?php

namespace Tests\Feature\Api\V1\Strategies\Index\Get;

use Tests\TestCase;

class BehaviorTest extends TestCase
{
    public function test_it_returns_a_successful_response(): void
    {
        $response = $this->getJson('/api/v1/strategies');

        $response->assertOk();
    }

    public function test_it_returns_ten_sample_objects(): void
    {
        $response = $this->getJson('/api/v1/strategies');

        $response->assertExactJson(
            collect(range(1, 10))->map(fn (int $id) => ['id' => $id])->all()
        );
    }
}

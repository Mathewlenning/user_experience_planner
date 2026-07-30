<?php

namespace Tests\Feature\Api\V1\Skeletons\Index\Get;

use Tests\TestCase;

class BehaviorTest extends TestCase
{
    public function test_it_returns_a_successful_response(): void
    {
        $response = $this->getJson('/api/v1/skeletons');

        $response->assertOk();
    }

    public function test_it_returns_ten_sample_objects(): void
    {
        $response = $this->getJson('/api/v1/skeletons');

        $response->assertExactJson(
            collect(range(1, 10))->map(fn (int $id) => ['id' => $id])->all()
        );
    }
}

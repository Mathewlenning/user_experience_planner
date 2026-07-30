<?php

namespace Tests\Feature\Api\V1\Skeletons\Item\Get;

use Tests\TestCase;

class BehaviorTest extends TestCase
{
    public function test_it_returns_a_successful_response(): void
    {
        $response = $this->getJson('/api/v1/skeletons/1');

        $response->assertOk();
    }

    public function test_it_echoes_back_the_requested_id(): void
    {
        $response = $this->getJson('/api/v1/skeletons/5');

        $response->assertExactJson(['id' => 5]);
    }
}

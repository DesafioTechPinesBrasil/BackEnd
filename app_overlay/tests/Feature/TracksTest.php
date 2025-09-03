<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Track;

class TracksTest extends TestCase
{
    use RefreshDatabase;

    public function test_top5_endpoint_returns_5()
    {
        Track::factory()->count(10)->create();
        $res = $this->getJson('/api/tracks/top5');
        $res->assertStatus(200)->assertJsonCount(5);
    }
}

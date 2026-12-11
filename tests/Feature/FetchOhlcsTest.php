<?php

namespace Tests\Feature;

use App\Models\Ohlc;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FetchOhlcsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_replaces_stored_ohlcs_with_the_latest_candles(): void
    {
        config(['services.fcsapi.key' => 'test-key']);

        $history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'status' => true,
                'response' => [
                    ['o' => '1.1118', 'h' => '1.112', 'l' => '1.1116', 'c' => '1.1117', 't' => 1583244000000, 'tm' => '2020-03-03 14:00:00'],
                    ['o' => '1.1117', 'h' => '1.1125', 'l' => '1.1110', 'c' => '1.1121', 't' => 1583247600000, 'tm' => '2020-03-03 15:00:00'],
                ],
            ])),
        ]));
        $stack->push(Middleware::history($history));
        $this->app->instance(Client::class, new Client(['handler' => $stack]));

        // A stale candle that must be removed by the refresh.
        Ohlc::create([
            'symbol_id' => 1, 'open' => 1, 'high' => 1, 'low' => 1, 'close' => 1,
            'uts' => 1, 'utc' => '2000-01-01 00:00:00',
        ]);

        $response = $this->postJson('/api/fetchohlcs', ['id' => 1]);

        $response->assertOk();
        $this->assertSame(200, $response->json());

        $this->assertSame(2, Ohlc::count());
        $this->assertDatabaseMissing('ohlcs', ['uts' => 1]);
        $this->assertDatabaseHas('ohlcs', ['symbol_id' => 1, 'uts' => 1583244000000, 'utc' => '2020-03-03 14:00:00']);
        $this->assertDatabaseHas('ohlcs', ['symbol_id' => 1, 'uts' => 1583247600000, 'utc' => '2020-03-03 15:00:00']);
        $this->assertEqualsWithDelta(1.1121, (float) Ohlc::where('uts', 1583247600000)->value('close'), 0.00001);

        $this->assertCount(1, $history);
        $uri = $history[0]['request']->getUri();
        $this->assertSame('GET', $history[0]['request']->getMethod());
        $this->assertSame('https://fcsapi.com/api-v2/forex/history', (string) $uri->withQuery(''));
        parse_str($uri->getQuery(), $query);
        $this->assertSame(['id' => '1', 'period' => '1h', 'access_key' => 'test-key'], $query);
    }

    public function test_api_user_route_requires_authentication(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
        $this->get('/api/user', ['Accept' => 'text/html'])->assertUnauthorized();
    }
}

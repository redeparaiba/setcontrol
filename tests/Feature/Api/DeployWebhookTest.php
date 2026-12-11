<?php

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class DeployWebhookTest extends TestCase
{
    private const DEPLOY_RELATIVE = 'deploy.txt';

    private const RATE_LIMIT_IP = '10.0.0.1';

    protected function tearDown(): void
    {
        $full = base_path('.deploy'.DIRECTORY_SEPARATOR.self::DEPLOY_RELATIVE);
        if (File::exists($full)) {
            File::delete($full);
        }

        RateLimiter::clear($this->throttleCacheKey(self::RATE_LIMIT_IP));

        parent::tearDown();
    }

    private function sign(string $body, string $secret): string
    {
        return 'sha256='.hash_hmac('sha256', $body, $secret);
    }

    /**
     * Laravel usa md5(nome_do_limiter.chave) como chave de cache do throttle.
     */
    private function throttleCacheKey(string $ip): string
    {
        return md5('deploy-webhook'.$ip);
    }

    private function postWebhook(string $body, array $server = []): TestResponse
    {
        $url = '/api/deploy/webhook';
        $defaultServer = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
        ];

        return $this->call('POST', $url, [], [], [], array_merge($defaultServer, $server), $body);
    }

    public function test_returns_401_when_signature_header_is_missing(): void
    {
        config(['services.bitbucket.webhook_secret' => 'secret']);
        $body = json_encode(['push' => ['changes' => []]]);

        $response = $this->postWebhook($body);

        $response->assertStatus(401);
    }

    public function test_returns_401_when_signature_format_is_invalid(): void
    {
        config(['services.bitbucket.webhook_secret' => 'secret']);
        $body = json_encode(['push' => ['changes' => []]]);

        $response = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => 'md5=abc',
        ]);

        $response->assertStatus(401);

        $response2 = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => 'not-a-valid-format',
        ]);

        $response2->assertStatus(401);
    }

    public function test_returns_401_when_signature_does_not_match(): void
    {
        config(['services.bitbucket.webhook_secret' => 'secret']);
        $body = json_encode(['push' => ['changes' => []]]);

        $response = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => 'sha256='.str_repeat('0', 64),
        ]);

        $response->assertStatus(401);
    }

    public function test_returns_401_when_secret_is_not_configured(): void
    {
        config(['services.bitbucket.webhook_secret' => null]);
        $body = json_encode(['push' => ['changes' => []]]);
        $sig = $this->sign($body, 'any');

        $response = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => $sig,
        ]);

        $response->assertStatus(401);
    }

    public function test_returns_202_and_creates_file_when_signature_is_valid(): void
    {
        config(['services.bitbucket.webhook_secret' => 'test-secret']);
        $payload = ['push' => ['changes' => []]];
        $body = json_encode($payload);
        $sig = $this->sign($body, 'test-secret');

        $response = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => $sig,
        ]);

        $response->assertStatus(202);
        $response->assertExactJson(['message' => 'Deploy triggered']);

        $fullPath = base_path('.deploy'.DIRECTORY_SEPARATOR.self::DEPLOY_RELATIVE);
        $this->assertFileExists($fullPath);
    }

    public function test_response_does_not_include_file_or_path(): void
    {
        config(['services.bitbucket.webhook_secret' => 'test-secret']);
        $body = json_encode(['push' => ['changes' => []]]);
        $sig = $this->sign($body, 'test-secret');

        $response = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => $sig,
        ]);

        $response->assertStatus(202);
        $response->assertJsonMissing(['file']);
        $decoded = $response->json();
        $this->assertIsArray($decoded);
        foreach ($decoded as $value) {
            if (is_string($value)) {
                $this->assertStringNotContainsString(base_path(), $value);
            }
        }
    }

    public function test_signature_validation_uses_raw_body_not_parsed_input(): void
    {
        config(['services.bitbucket.webhook_secret' => 'raw-body-secret']);
        $body = '{"z":1,"a":2}';
        $sig = $this->sign($body, 'raw-body-secret');

        $response = $this->postWebhook($body, [
            'HTTP_X_HUB_SIGNATURE' => $sig,
        ]);

        $response->assertStatus(202);
        $response->assertExactJson(['message' => 'Deploy triggered']);
    }

    public function test_rate_limit_returns_429_after_threshold(): void
    {
        RateLimiter::clear($this->throttleCacheKey(self::RATE_LIMIT_IP));

        config(['services.bitbucket.webhook_secret' => 'rate-limit-secret']);
        $body = json_encode(['push' => ['changes' => []]]);
        $sig = $this->sign($body, 'rate-limit-secret');

        $serverBase = [
            'HTTP_X_HUB_SIGNATURE' => $sig,
            'REMOTE_ADDR' => self::RATE_LIMIT_IP,
        ];

        for ($i = 0; $i < 10; $i++) {
            $r = $this->postWebhook($body, $serverBase);
            $r->assertStatus(202);
        }

        $eleventh = $this->postWebhook($body, $serverBase);
        $eleventh->assertStatus(429);
    }
}

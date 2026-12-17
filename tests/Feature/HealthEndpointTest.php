<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use SciFY\LaravelHealthEndpoint\CheckRegistry;
use Spatie\Health\Checks\Check;
use Tests\TestCase;

/**
 * GET /health comes from scify/laravel-health-endpoint, which tests the endpoint itself.
 *
 * These tests cover the application side: the package is installed and routed, and the
 * production drivers with config/health-endpoint.php select the expected checks.
 */
class HealthEndpointTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const string TOKEN = 'a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1a1';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('health-endpoint.token', self::TOKEN);
    }

    #[Test]
    public function health_endpoint_returns_empty_not_found_without_token(): void
    {
        $response = $this->get('/health');

        $response->assertNotFound();
        $this->assertSame('', $response->getContent());
    }

    #[Test]
    public function health_endpoint_returns_shared_contract_for_valid_token(): void
    {
        $appName = 'Fictional Game';
        config()->set('app.name', $appName);

        $response = $this->get('/health', ['X-Health-Token' => self::TOKEN]);

        $this->assertContains($response->status(), [200, 503]);
        // The major version only: a minor package update adds optional fields.
        $response
            ->assertJsonPath('schema_version', fn (string $version): bool => str_starts_with($version, '1.'))
            ->assertJsonPath('app.name', $appName)
            ->assertJsonStructure([
                'status',
                'checked_at',
                'duration_ms',
                'checks' => [['name', 'status', 'summary', 'duration_ms', 'meta']],
            ]);
    }

    #[Test]
    public function production_drivers_select_checks_in_contract_order(): void
    {
        config()->set('mail.default', 'mailgun');
        config()->set('queue.default', 'sync');
        config()->set('cache.default', 'file');
        config()->set('session.driver', 'file');
        config()->set('sentry.dsn', 'https://publickey@errors.example.org/3');

        $names = array_map(
            fn (Check $check): string => $check->getName(),
            resolve(CheckRegistry::class)->checks(),
        );

        $this->assertSame(
            ['database', 'cache', 'mail', 'disk', 'debug_mode', 'environment', 'error_tracker'],
            $names,
        );
    }
}

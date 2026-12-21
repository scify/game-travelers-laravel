<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AppVersionTest extends TestCase
{
    #[Test]
    public function version_comes_from_package_json(): void
    {
        $package = json_decode((string) file_get_contents(base_path('package.json')), true);

        $this->assertSame($package['version'], config('app.version'));
    }

    #[Test]
    public function landing_footer_shows_the_version_and_the_commit(): void
    {
        config()->set('app.commit', 'abc1234');

        $this->get('/')->assertOk()->assertSee('v' . config('app.version') . ' (abc1234)');
    }

    #[Test]
    public function login_footer_shows_the_version_and_the_commit(): void
    {
        config()->set('app.commit', 'abc1234');

        $this->get('/login')->assertOk()->assertSee('v' . config('app.version') . ' (abc1234)');
    }

    #[Test]
    public function landing_footer_shows_only_the_version_without_a_commit(): void
    {
        config()->set('app.commit');

        $this->get('/')->assertOk()->assertSeeHtml('v' . config('app.version') . '</p>');
    }
}

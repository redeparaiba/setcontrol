<?php

namespace Tests\Unit\Services;

use App\Services\DeployService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class DeployServiceTest extends TestCase
{
    private ?string $testBasePath = null;

    protected function tearDown(): void
    {
        if ($this->testBasePath !== null && File::isDirectory($this->testBasePath)) {
            File::deleteDirectory($this->testBasePath);
            $this->testBasePath = null;
        }

        parent::tearDown();
    }

    public function test_creates_deploy_directory_if_missing(): void
    {
        $this->testBasePath = storage_path('framework/testing/deploy_'.uniqid());
        $this->assertDirectoryDoesNotExist($this->testBasePath);

        $service = new DeployService($this->testBasePath);
        $service->triggerDeploy();

        $this->assertDirectoryExists($this->testBasePath);
    }

    public function test_writes_deploy_txt(): void
    {
        $this->testBasePath = storage_path('framework/testing/deploy_'.uniqid());
        $service = new DeployService($this->testBasePath);
        $service->triggerDeploy();

        $path = $this->testBasePath.DIRECTORY_SEPARATOR.'deploy.txt';
        $this->assertFileExists($path);
    }

    public function test_file_contains_expected_content(): void
    {
        $this->testBasePath = storage_path('framework/testing/deploy_'.uniqid());
        $service = new DeployService($this->testBasePath);
        $service->triggerDeploy();
        $content = File::get($this->testBasePath.DIRECTORY_SEPARATOR.'deploy.txt');

        $this->assertStringContainsString('Deploy triggered at', $content);
    }

    public function test_second_call_overwrites_same_file(): void
    {
        $this->testBasePath = storage_path('framework/testing/deploy_'.uniqid());
        $service = new DeployService($this->testBasePath);
        $path = $this->testBasePath.DIRECTORY_SEPARATOR.'deploy.txt';
        File::ensureDirectoryExists($this->testBasePath);
        File::put($path, 'placeholder');

        $service->triggerDeploy();
        $content = File::get($path);

        $this->assertStringContainsString('Deploy triggered at', $content);
        $this->assertStringNotContainsString('placeholder', $content);
        $this->assertCount(1, File::files($this->testBasePath));
    }
}

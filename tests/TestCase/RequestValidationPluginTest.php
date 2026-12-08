<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Test\TestCase;

use Cake\Core\Configure;
use Cake\Core\PluginCollection;
use Cake\Error\Renderer\WebExceptionRenderer;
use Cake\Http\BaseApplication;
use Cake\Http\MiddlewareQueue;
use Cake\TestSuite\TestCase;
use LordSimal\RequestValidation\Error\ValidationExceptionRenderer;
use LordSimal\RequestValidation\RequestValidationPlugin;

class RequestValidationPluginTest extends TestCase
{
    protected function tearDown(): void
    {
        parent::tearDown();
        Configure::delete('Error.exceptionRenderer');
    }

    public function testPluginName(): void
    {
        $this->assertSame('LordSimal/RequestValidation', (new RequestValidationPlugin())->getName());

        $plugins = new PluginCollection();
        $plugin = $plugins->create('LordSimal/RequestValidation');
        $this->assertInstanceOf(RequestValidationPlugin::class, $plugin);
    }

    public function testBootstrapSetsRendererWhenNotConfigured(): void
    {
        Configure::delete('Error.exceptionRenderer');
        (new RequestValidationPlugin())->bootstrap($this->createApp());

        $this->assertSame(ValidationExceptionRenderer::class, Configure::read('Error.exceptionRenderer'));
    }

    public function testBootstrapReplacesDefaultRenderer(): void
    {
        Configure::write('Error.exceptionRenderer', WebExceptionRenderer::class);
        (new RequestValidationPlugin())->bootstrap($this->createApp());

        $this->assertSame(ValidationExceptionRenderer::class, Configure::read('Error.exceptionRenderer'));
    }

    public function testBootstrapKeepsCustomRenderer(): void
    {
        Configure::write('Error.exceptionRenderer', 'App\Error\AppExceptionRenderer');
        (new RequestValidationPlugin())->bootstrap($this->createApp());

        $this->assertSame('App\Error\AppExceptionRenderer', Configure::read('Error.exceptionRenderer'));
    }

    protected function createApp(): BaseApplication
    {
        return new class (CONFIG) extends BaseApplication {
            public function middleware($middlewareQueue): MiddlewareQueue
            {
                return $middlewareQueue;
            }
        };
    }
}

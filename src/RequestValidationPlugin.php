<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation;

use Cake\Core\BasePlugin;
use Cake\Core\Configure;
use Cake\Core\PluginApplicationInterface;
use Cake\Error\Renderer\WebExceptionRenderer;
use LordSimal\RequestValidation\Error\ValidationExceptionRenderer;

class RequestValidationPlugin extends BasePlugin
{
    protected bool $consoleEnabled = false;

    protected bool $middlewareEnabled = false;

    protected bool $routesEnabled = false;

    protected bool $servicesEnabled = false;

    protected bool $eventsEnabled = false;

    /**
     * Use the `ValidationExceptionRenderer` unless the application configured its own renderer.
     *
     * Load the plugin with `['bootstrap' => false]` to opt out.
     *
     * @param \Cake\Core\PluginApplicationInterface $app The host application
     * @return void
     */
    public function bootstrap(PluginApplicationInterface $app): void
    {
        $renderer = Configure::read('Error.exceptionRenderer');
        if ($renderer === null || $renderer === WebExceptionRenderer::class) {
            Configure::write('Error.exceptionRenderer', ValidationExceptionRenderer::class);
        }
    }
}

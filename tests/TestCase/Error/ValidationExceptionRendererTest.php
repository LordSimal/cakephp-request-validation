<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Test\TestCase\Error;

use Cake\Core\Configure;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\ServerRequest;
use Cake\Routing\Router;
use Cake\TestSuite\TestCase;
use LordSimal\RequestValidation\Error\ValidationExceptionRenderer;
use LordSimal\RequestValidation\Exception\ValidationException;

class ValidationExceptionRendererTest extends TestCase
{
    protected array $errors = [
        'email' => ['email' => 'The provided value must be an e-mail address'],
        'name' => ['_required' => 'This field is required'],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Router::reload();
    }

    public function testJsonContainsErrors(): void
    {
        Configure::write('debug', false);
        $request = (new ServerRequest(['url' => 'users/add']))->withHeader('Accept', 'application/json');

        $renderer = new ValidationExceptionRenderer(new ValidationException($this->errors), $request);
        $response = $renderer->render();

        $this->assertSame(422, $response->getStatusCode());
        $this->assertSame([
            'message' => 'Validation failed',
            'url' => '/users/add',
            'code' => 422,
            'errors' => $this->errors,
        ], json_decode((string)$response->getBody(), true));
    }

    public function testJsonContainsErrorsInDebugMode(): void
    {
        Configure::write('debug', true);
        $request = (new ServerRequest(['url' => 'users/add']))->withHeader('Accept', 'application/json');

        $renderer = new ValidationExceptionRenderer(new ValidationException($this->errors), $request);
        $body = json_decode((string)$renderer->render()->getBody(), true);

        $this->assertSame($this->errors, $body['errors']);
        $this->assertArrayHasKey('file', $body);
    }

    public function testHtmlTemplateReceivesErrors(): void
    {
        Configure::write('debug', false);
        $request = new ServerRequest(['url' => 'users/add']);

        $renderer = new ValidationExceptionRenderer(new ValidationException($this->errors), $request);
        $response = $renderer->render();
        $body = (string)$response->getBody();

        $this->assertSame(422, $response->getStatusCode());
        $this->assertStringContainsString('<h2>Validation failed</h2>', $body);
        $this->assertStringContainsString('email: The provided value must be an e-mail address', $body);
        $this->assertStringContainsString('name: This field is required', $body);
    }

    public function testOtherExceptionsAreUnchanged(): void
    {
        Configure::write('debug', false);
        $request = (new ServerRequest(['url' => 'users/view/1']))->withHeader('Accept', 'application/json');

        $renderer = new ValidationExceptionRenderer(new NotFoundException('Not here'), $request);
        $response = $renderer->render();

        $this->assertSame(404, $response->getStatusCode());
        $this->assertSame([
            'message' => 'Not here',
            'url' => '/users/view/1',
            'code' => 404,
        ], json_decode((string)$response->getBody(), true));
    }
}

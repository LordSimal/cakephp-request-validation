<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Test\TestCase\Controller;

use Cake\Http\ServerRequest;
use Cake\TestSuite\TestCase;
use Cake\Validation\Validator;
use LordSimal\RequestValidation\Exception\ValidationException;
use TestApp\Controller\UsersController;

class RequestValidationTraitTest extends TestCase
{
    public function testValidateRequest(): void
    {
        $request = new ServerRequest(['post' => ['email' => 'foo@example.com', 'role' => 'admin']]);
        $controller = new UsersController($request);

        $result = $controller->callValidateRequest(
            fn(Validator $validator): Validator => $validator->requirePresence('email')->email('email'),
        );
        $this->assertSame(['email' => 'foo@example.com'], $result);
    }

    public function testValidateRequestWithCustomData(): void
    {
        $request = new ServerRequest(['query' => ['page' => 'nope']]);
        $controller = new UsersController($request);

        $this->expectException(ValidationException::class);
        $controller->callValidateRequest(
            fn(Validator $validator): Validator => $validator->naturalNumber('page'),
            $request->getQueryParams(),
        );
    }
}

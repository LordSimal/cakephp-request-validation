<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Test\TestCase;

use Cake\Http\ServerRequest;
use Cake\TestSuite\TestCase;
use Cake\Validation\Validator;
use LordSimal\RequestValidation\Exception\ValidationException;
use LordSimal\RequestValidation\RequestValidator;

class RequestValidatorTest extends TestCase
{
    protected RequestValidator $requestValidator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->requestValidator = new RequestValidator();
    }

    public function testValidateWithValidatorInstance(): void
    {
        $request = new ServerRequest(['post' => [
            'email' => 'foo@example.com',
            'age' => '21',
            'is_admin' => '1',
        ]]);
        $validator = (new Validator())
            ->requirePresence('email')
            ->email('email')
            ->integer('age')
            ->allowEmptyString('nickname');

        $result = $this->requestValidator->validate($request, $validator);
        $this->assertSame(['email' => 'foo@example.com', 'age' => '21'], $result);
    }

    public function testValidateWithClosure(): void
    {
        $request = new ServerRequest(['post' => ['email' => 'foo@example.com']]);

        $result = $this->requestValidator->validate($request, function (Validator $validator): Validator {
            return $validator->requirePresence('email')->email('email');
        });
        $this->assertSame(['email' => 'foo@example.com'], $result);

        $result = $this->requestValidator->validate($request, function (Validator $validator): void {
            $validator->requirePresence('email')->email('email');
        });
        $this->assertSame(['email' => 'foo@example.com'], $result);
    }

    public function testValidateWithCustomData(): void
    {
        $request = new ServerRequest([
            'query' => ['page' => '2'],
            'post' => ['page' => 'nope'],
        ]);
        $validator = (new Validator())->naturalNumber('page');

        $result = $this->requestValidator->validate($request, $validator, $request->getQueryParams());
        $this->assertSame(['page' => '2'], $result);
    }

    public function testValidateFailureThrowsException(): void
    {
        $request = new ServerRequest(['post' => ['email' => 'not an email']]);
        $validator = (new Validator())
            ->requirePresence('email')
            ->email('email')
            ->requirePresence('name');

        try {
            $this->requestValidator->validate($request, $validator);
            $this->fail('No exception thrown');
        } catch (ValidationException $e) {
            $this->assertSame(422, $e->getCode());
            $this->assertSame('Validation failed', $e->getMessage());
            $this->assertSame($validator, $e->getValidator());
            $errors = $e->getErrors();
            $this->assertArrayHasKey('email', $errors['email']);
            $this->assertArrayHasKey('_required', $errors['name']);
        }
    }

    public function testValidateNewRecord(): void
    {
        $request = new ServerRequest(['post' => []]);
        $validator = (new Validator())->requirePresence('id', 'update');

        $this->assertSame([], $this->requestValidator->validate($request, $validator));

        $this->expectException(ValidationException::class);
        $this->requestValidator->validate($request, $validator, null, false);
    }

    public function testValidateNonArrayBody(): void
    {
        $request = (new ServerRequest())->withParsedBody(null);
        $validator = (new Validator())->requirePresence('email');

        $this->expectException(ValidationException::class);
        $this->requestValidator->validate($request, $validator);
    }

    public function testValidateData(): void
    {
        $result = $this->requestValidator->validateData(
            ['title' => 'Hello', 'extra' => 'dropped'],
            fn(Validator $validator): Validator => $validator->notEmptyString('title'),
        );
        $this->assertSame(['title' => 'Hello'], $result);
    }
}

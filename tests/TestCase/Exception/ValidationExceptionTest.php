<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Test\TestCase\Exception;

use Cake\Form\Form;
use Cake\Http\Exception\UnprocessableContentException;
use Cake\TestSuite\TestCase;
use Cake\Validation\Validator;
use Cake\View\Form\FormContext;
use LordSimal\RequestValidation\Exception\ValidationException;

class ValidationExceptionTest extends TestCase
{
    public function testDefaults(): void
    {
        $exception = new ValidationException(['email' => ['email' => 'Invalid']]);

        $this->assertInstanceOf(UnprocessableContentException::class, $exception);
        $this->assertSame(422, $exception->getCode());
        $this->assertSame('Validation failed', $exception->getMessage());
        $this->assertSame(['email' => ['email' => 'Invalid']], $exception->getErrors());
        $this->assertNull($exception->getValidator());
    }

    public function testCustomMessage(): void
    {
        $exception = new ValidationException([], null, 'Check your input');
        $this->assertSame('Check your input', $exception->getMessage());
    }

    public function testToForm(): void
    {
        $validator = (new Validator())
            ->requirePresence('email')
            ->email('email', false, 'Invalid email')
            ->notEmptyString('name');
        $errors = $validator->validate(['email' => 'nope']);
        $exception = new ValidationException($errors, $validator);

        $form = $exception->toForm();
        $this->assertSame($validator, $form->getValidator());
        $this->assertSame($errors, $form->getErrors());

        $context = new FormContext(['entity' => $form]);
        $this->assertTrue($context->hasError('email'));
        $this->assertSame(['email' => 'Invalid email'], $context->error('email'));
        $this->assertTrue($context->isRequired('name'));
        $this->assertFalse($context->hasError('name'));
    }

    public function testToFormWithExistingForm(): void
    {
        $form = new Form();
        $exception = new ValidationException(['title' => ['_empty' => 'Required']]);

        $this->assertSame($form, $exception->toForm($form));
        $this->assertSame(['title' => ['_empty' => 'Required']], $form->getErrors());
    }
}

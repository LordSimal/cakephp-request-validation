<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Exception;

use Cake\Form\Form;
use Cake\Http\Exception\UnprocessableContentException;
use Cake\Validation\Validator;
use Throwable;

/**
 * Represents an HTTP 422 error caused by failed request data validation.
 *
 * The validation errors are available via `getErrors()`. When rendered by
 * the `ValidationExceptionRenderer` they are included in serialized
 * (e.g. JSON) error responses under the `errors` key.
 */
class ValidationException extends UnprocessableContentException
{
    /**
     * Constructor
     *
     * @param array<string, mixed> $errors The validation errors as returned by `Validator::validate()`.
     * @param \Cake\Validation\Validator|null $validator The validator that produced the errors.
     * @param string|null $message If no message is given 'Validation failed' will be the message.
     * @param int|null $code Status code, defaults to 422
     * @param \Throwable|null $previous The previous exception.
     */
    public function __construct(
        protected array $errors,
        protected ?Validator $validator = null,
        ?string $message = null,
        ?int $code = null,
        ?Throwable $previous = null,
    ) {
        if (!$message) {
            $message = 'Validation failed';
        }
        parent::__construct($message, $code, $previous);
    }

    /**
     * Get the validation errors.
     *
     * Outer keys are field names, inner keys are validation rule names and
     * values are the error messages.
     *
     * @return array<string, mixed>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get the validator that produced the errors, if available.
     */
    public function getValidator(): ?Validator
    {
        return $this->validator;
    }

    /**
     * Create a `Form` carrying the validator and the validation errors.
     *
     * Passing the result to `FormHelper::create()` renders the error messages
     * and required markers for each field.
     *
     * @param \Cake\Form\Form|null $form The form to populate. A new `Form` is created if omitted.
     */
    public function toForm(?Form $form = null): Form
    {
        $form ??= new Form();
        if ($this->validator !== null) {
            $form->setValidator(Form::DEFAULT_VALIDATOR, $this->validator);
        }

        return $form->setErrors($this->errors);
    }
}

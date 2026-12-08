<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation;

use Cake\Validation\Validator;
use Closure;
use LordSimal\RequestValidation\Exception\ValidationException;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Validates request data without needing an entity or a form.
 */
class RequestValidator
{
    /**
     * Validate the request data, or the given data, against a validator.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request The request to read the data from.
     * @param \Cake\Validation\Validator|\Closure(\Cake\Validation\Validator): (\Cake\Validation\Validator|null) $validator
     *   A validator instance or a closure that receives a new validator to configure.
     *   The closure may return a validator, otherwise the passed in instance is used.
     * @param array<string, mixed>|null $data The data to validate. Defaults to the parsed request body.
     * @param bool $newRecord Whether the data should be treated as a new record. This affects
     *   rules using `'create'` / `'update'` modes, e.g. `requirePresence('field', 'create')`.
     * @return array<string, mixed> The validated data, restricted to fields defined on the validator.
     * @throws \LordSimal\RequestValidation\Exception\ValidationException When validation fails.
     */
    public function validate(
        ServerRequestInterface $request,
        Validator|Closure $validator,
        ?array $data = null,
        bool $newRecord = true,
    ): array {
        if ($data === null) {
            $body = $request->getParsedBody();
            $data = is_array($body) ? $body : [];
        }

        return $this->validateData($data, $validator, $newRecord);
    }

    /**
     * Validate an array of data against a validator.
     *
     * @param array<string, mixed> $data The data to validate.
     * @param \Cake\Validation\Validator|\Closure(\Cake\Validation\Validator): (\Cake\Validation\Validator|null) $validator
     *   A validator instance or a closure that receives a new validator to configure.
     * @param bool $newRecord Whether the data should be treated as a new record.
     * @return array<string, mixed> The validated data, restricted to fields defined on the validator.
     * @throws \LordSimal\RequestValidation\Exception\ValidationException When validation fails.
     */
    public function validateData(array $data, Validator|Closure $validator, bool $newRecord = true): array
    {
        $validator = $this->resolveValidator($validator);

        $errors = $validator->validate($data, $newRecord);
        if ($errors) {
            throw new ValidationException($errors, $validator);
        }

        $validated = [];
        foreach ($validator as $field => $rules) {
            if (array_key_exists($field, $data)) {
                $validated[$field] = $data[$field];
            }
        }

        return $validated;
    }

    /**
     * Turn a closure into a configured validator.
     *
     * @param \Cake\Validation\Validator|\Closure(\Cake\Validation\Validator): (\Cake\Validation\Validator|null) $validator
     */
    protected function resolveValidator(Validator|Closure $validator): Validator
    {
        if ($validator instanceof Validator) {
            return $validator;
        }

        $instance = new Validator();
        $result = $validator($instance);

        return $result instanceof Validator ? $result : $instance;
    }
}

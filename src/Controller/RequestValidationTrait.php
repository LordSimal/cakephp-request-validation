<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Controller;

use Cake\Validation\Validator;
use Closure;
use LordSimal\RequestValidation\RequestValidator;

/**
 * Adds `validateRequest()` to controllers.
 *
 * ```
 * class UsersController extends AppController
 * {
 *     use RequestValidationTrait;
 *
 *     public function add()
 *     {
 *         $data = $this->validateRequest(fn (Validator $validator) => $validator
 *             ->requirePresence('email')
 *             ->email('email'));
 *     }
 * }
 * ```
 *
 * @mixin \Cake\Controller\Controller
 */
trait RequestValidationTrait
{
    /**
     * Validate the current request data, or the given data, against a validator.
     *
     * @param \Cake\Validation\Validator|\Closure(\Cake\Validation\Validator): (\Cake\Validation\Validator|null) $validator
     *   A validator instance or a closure that receives a new validator to configure.
     *   The closure may return a validator, otherwise the passed in instance is used.
     * @param array<string, mixed>|null $data The data to validate. Defaults to the request data.
     * @param bool $newRecord Whether the data should be treated as a new record. This affects
     *   rules using `'create'` / `'update'` modes, e.g. `requirePresence('field', 'create')`.
     * @return array<string, mixed> The validated data, restricted to fields defined on the validator.
     * @throws \LordSimal\RequestValidation\Exception\ValidationException When validation fails.
     */
    protected function validateRequest(Validator|Closure $validator, ?array $data = null, bool $newRecord = true): array
    {
        return (new RequestValidator())->validate($this->getRequest(), $validator, $data, $newRecord);
    }
}

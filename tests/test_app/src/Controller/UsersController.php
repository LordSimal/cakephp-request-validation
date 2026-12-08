<?php
declare(strict_types=1);

namespace TestApp\Controller;

use Cake\Controller\Controller;
use Cake\Validation\Validator;
use Closure;
use LordSimal\RequestValidation\Controller\RequestValidationTrait;

class UsersController extends Controller
{
    use RequestValidationTrait;

    /**
     * Expose the protected trait method for tests.
     *
     * @param \Cake\Validation\Validator|\Closure $validator Validator
     * @param array<string, mixed>|null $data Data
     * @param bool $newRecord New record
     * @return array<string, mixed>
     */
    public function callValidateRequest(Validator|Closure $validator, ?array $data = null, bool $newRecord = true): array
    {
        return $this->validateRequest($validator, $data, $newRecord);
    }
}

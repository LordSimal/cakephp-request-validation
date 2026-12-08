# Validating Requests

## Defining Rules

`validateRequest()` accepts either a `Validator` instance or a closure.

### Closure

The closure receives a new `Validator`. You can return it, or just configure it:

```php
use Cake\Validation\Validator;

$data = $this->validateRequest(fn (Validator $validator) => $validator
    ->requirePresence('title')
    ->notEmptyString('title')
    ->maxLength('title', 255));

// Returning nothing works as well
$data = $this->validateRequest(function (Validator $validator): void {
    $validator->requirePresence('title')->notEmptyString('title');
});
```

### Validator Instance

If you reuse the same rules in several places, build a `Validator` class:

::: code-group

```php [src/Validation/CreateArticleValidator.php]
namespace App\Validation;

use Cake\Validation\Validator;

class CreateArticleValidator extends Validator
{
    public function __construct()
    {
        parent::__construct();

        $this
            ->requirePresence('title')
            ->notEmptyString('title')
            ->maxLength('title', 255)
            ->requirePresence('body')
            ->notEmptyString('body');
    }
}
```

```php [src/Controller/ArticlesController.php]
use App\Validation\CreateArticleValidator;

public function add()
{
    $data = $this->validateRequest(new CreateArticleValidator());
    // ...
}
```

:::

All features of CakePHP's
[Validator](https://book.cakephp.org/5/en/core-libraries/validation.html) work,
including custom messages, providers, conditional rules and nested validators.

## Which Data Is Validated

By default the request data (`$this->request->getData()`) is validated.
Pass an array as the second argument to validate other data, for example query parameters:

```php
$query = $this->validateRequest(
    fn (Validator $validator) => $validator
        ->naturalNumber('page')
        ->inList('sort', ['title', 'created']),
    $this->request->getQueryParams(),
);
```

If the request body can't be parsed into an array, an empty array is validated.
Required fields then fail as expected.

## Returned Data

On success, only the fields that have rules on the validator are returned.
Like Laravel's `validated()`, this protects you from unexpected fields, for example
an `is_admin` flag sent by a client:

```php
// Request data: ['email' => 'foo@example.com', 'is_admin' => '1']
$data = $this->validateRequest(fn (Validator $validator) => $validator->email('email'));

// $data === ['email' => 'foo@example.com']
```

The full request data is still available through `$this->request->getData()`.

::: tip
A field that is optional and has no rule still needs to be listed on the validator
to be returned, e.g. with `$validator->allowEmptyString('nickname')`.
:::

## New And Existing Records

Rules can be limited to new or existing records using `'create'` and `'update'`, like
`requirePresence('id', 'update')`. By default the data is treated as a new record.
Pass `false` as the third argument to validate it as an update:

```php
$data = $this->validateRequest($validator, null, false);
```

## Outside Of Controllers

The trait is a thin wrapper around `LordSimal\RequestValidation\RequestValidator`. You can use
that class anywhere you have a PSR-7 request, for example in a middleware or a service:

```php
use LordSimal\RequestValidation\RequestValidator;

$data = (new RequestValidator())->validate($request, $validator);

// Or validate any array
$data = (new RequestValidator())->validateData($array, $validator);
```

When the request has no parsed array body, `RequestValidator::validate()` validates an empty array.

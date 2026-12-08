# Getting Started

CakePHP Request Validation lets you validate request data in a controller without
creating an entity or a `Form` class. It is mainly meant for API endpoints.

```php
$data = $this->validateRequest(fn (Validator $validator) => $validator
    ->requirePresence('email')
    ->email('email')
    ->integer('age'));
```

If the data is valid, `$data` contains only the validated fields. If not, a
`ValidationException` is thrown and the client gets a `422 Unprocessable Content`
response that contains the validation errors.

## Requirements

- PHP 8.2+
- CakePHP 5.3+

## Install

```bash
composer require lordsimal/cakephp-request-validation
```

## Load The Plugin

```bash
bin/cake plugin load LordSimal/RequestValidation
```

or add it manually:

::: code-group

```php [config/plugins.php]
return [
    // ...
    'LordSimal/RequestValidation' => [],
];
```

:::

Loading the plugin registers the `ValidationExceptionRenderer`, which adds the
validation errors to error responses. See [Error Responses](./error-responses.md)
if your application already uses a custom exception renderer.

## Use It In A Controller

Add the `RequestValidationTrait` to your controller, for example to your `AppController`:

::: code-group

```php [src/Controller/AppController.php]
use Cake\Controller\Controller;
use LordSimal\RequestValidation\Controller\RequestValidationTrait;

class AppController extends Controller
{
    use RequestValidationTrait;
}
```

:::

Then validate the request data in your actions:

::: code-group

```php [src/Controller/UsersController.php]
use Cake\Validation\Validator;

public function add()
{
    $data = $this->validateRequest(function (Validator $validator) {
        return $validator
            ->requirePresence('email')
            ->email('email')
            ->requirePresence('name')
            ->notEmptyString('name');
    });

    $user = $this->Users->newEntity($data);
    // ...
}
```

:::

When validation fails, the response looks like this:

```json
{
    "message": "Validation failed",
    "url": "/users/add",
    "code": 422,
    "errors": {
        "email": {
            "email": "The provided value must be an e-mail address"
        },
        "name": {
            "_required": "This field is required"
        }
    }
}
```

## When To Use This Plugin

For HTML forms, patching entities or using `Cake\Form\Form` is still the
recommended approach, because `FormHelper` works with them directly. This plugin
is most useful for API endpoints, where you want to validate input and return
a `422` response with the errors.
See [HTML Forms](./html-forms.md) if you want to use it for HTML forms anyway.

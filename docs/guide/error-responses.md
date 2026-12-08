# Error Responses

When validation fails, a `LordSimal\RequestValidation\Exception\ValidationException` is thrown.
It extends CakePHP's `UnprocessableContentException`, so the response status is `422`.

```php
use LordSimal\RequestValidation\Exception\ValidationException;

try {
    $data = $this->validateRequest($validator);
} catch (ValidationException $e) {
    $e->getErrors();    // The validation errors
    $e->getValidator(); // The validator that produced them
}
```

## Exception Renderer

CakePHP's default `WebExceptionRenderer` only adds exception details to the response
in debug mode. The plugin provides `LordSimal\RequestValidation\Error\ValidationExceptionRenderer`,
which always adds the errors as the `errors` view variable and serializes them.
This means JSON and XML responses always contain them:

```json
{
    "message": "Validation failed",
    "url": "/users/add",
    "code": 422,
    "errors": {
        "email": {
            "email": "The provided value must be an e-mail address"
        }
    }
}
```

When the plugin is loaded, it sets `Error.exceptionRenderer` to the
`ValidationExceptionRenderer`, but only if no renderer, or CakePHP's default
`WebExceptionRenderer`, is configured.

::: info
The renderer is configured when the plugin is bootstrapped. That's after your
`config/bootstrap.php` registered the `ExceptionTrap`, but before the
`ErrorHandlerMiddleware` is created. Exceptions thrown while handling a request,
like the ones from your controllers, are rendered by the `ErrorHandlerMiddleware`
and therefore include the errors.
:::

### Custom Exception Renderer

If your application already uses its own renderer, add the
`ValidationExceptionRendererTrait` to it:

::: code-group

```php [src/Error/AppExceptionRenderer.php]
namespace App\Error;

use Cake\Error\Renderer\WebExceptionRenderer;
use LordSimal\RequestValidation\Error\ValidationExceptionRendererTrait;

class AppExceptionRenderer extends WebExceptionRenderer
{
    use ValidationExceptionRendererTrait;
}
```

:::

### Opting Out

To keep the plugin from changing the configured exception renderer, load it without its bootstrap:

::: code-group

```php [config/plugins.php]
return [
    'LordSimal/RequestValidation' => ['bootstrap' => false],
];
```

:::

## HTML Error Pages

For HTML requests the `error400` template is rendered, as for every other 4xx error.
The `$errors` variable is available in that template:

::: code-group

```php [templates/Error/error400.php]
<?php if (!empty($errors)) : ?>
    <ul>
        <?php foreach ($errors as $field => $fieldErrors) : ?>
            <?php foreach (\Cake\Utility\Hash::flatten((array)$fieldErrors) as $error) : ?>
                <li><?= h($field) ?>: <?= h($error) ?></li>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
```

:::

## Throwing It Yourself

You can also throw the exception yourself, for example after validating a `Form`:

```php
use LordSimal\RequestValidation\Exception\ValidationException;

$form = new ContactForm();
if (!$form->validate($this->request->getData())) {
    throw new ValidationException($form->getErrors(), $form->getValidator());
}
```

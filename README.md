# CakePHP Request Validation Plugin

[![Latest Stable Version](https://poser.pugx.org/lordsimal/cakephp-request-validation/v)](https://packagist.org/packages/lordsimal/cakephp-request-validation) [![Total Downloads](https://poser.pugx.org/lordsimal/cakephp-request-validation/downloads)](https://packagist.org/packages/lordsimal/cakephp-request-validation) [![License](https://poser.pugx.org/lordsimal/cakephp-request-validation/license)](https://packagist.org/packages/lordsimal/cakephp-request-validation) [![PHP Version Require](https://poser.pugx.org/lordsimal/cakephp-request-validation/require/php)](https://packagist.org/packages/lordsimal/cakephp-request-validation)

Validate CakePHP request data without entities or forms, and return `422` responses that include the validation errors.

```php
$data = $this->validateRequest(fn (Validator $validator) => $validator
    ->requirePresence('email')
    ->email('email'));
```

## Documentation

See https://lordsimal.github.io/cakephp-request-validation/

## License
The plugin is available as open source under the terms of the [MIT License](https://github.com/lordsimal/cakephp-request-validation/blob/main/LICENSE).

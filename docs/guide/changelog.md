# Changelog

## Version 0.1.0

Initial release.

::: warning
Until 1.0, minor releases (0.x) may contain breaking changes.
:::

- `RequestValidationTrait::validateRequest()` for controllers
- `RequestValidator` to validate requests and arrays anywhere
- `ValidationException` (422) with `getErrors()`, `getValidator()` and `toForm()`
- `ValidationExceptionRenderer` and `ValidationExceptionRendererTrait` to include the errors in error responses

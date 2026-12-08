<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Error;

use Cake\Error\Renderer\WebExceptionRenderer;

/**
 * Exception renderer which includes validation errors in error responses.
 */
class ValidationExceptionRenderer extends WebExceptionRenderer
{
    use ValidationExceptionRendererTrait;
}

<?php
declare(strict_types=1);

namespace LordSimal\RequestValidation\Error;

use Cake\Http\Response;
use LordSimal\RequestValidation\Exception\ValidationException;

/**
 * Adds the validation errors of a `ValidationException` to the error response.
 *
 * Use this trait in your own exception renderer if you already extend
 * `Cake\Error\Renderer\WebExceptionRenderer`.
 *
 * The errors are set as the `errors` view variable and added to the
 * serialized variables, so JSON and XML responses contain them.
 *
 * @mixin \Cake\Error\Renderer\WebExceptionRenderer
 */
trait ValidationExceptionRendererTrait
{
    /**
     * @inheritDoc
     */
    protected function _outputMessage(string $template, bool $skipControllerCheck = false): Response
    {
        if ($this->error instanceof ValidationException) {
            $this->controller->set('errors', $this->error->getErrors());

            $builder = $this->controller->viewBuilder();
            $serialize = (array)$builder->getOption('serialize');
            if (!in_array('errors', $serialize, true)) {
                $serialize[] = 'errors';
            }
            $builder->setOption('serialize', $serialize);
        }

        return parent::_outputMessage($template, $skipControllerCheck);
    }
}

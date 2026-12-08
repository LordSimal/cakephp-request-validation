# HTML Forms

For HTML forms, patching entities or using `Cake\Form\Form` is still the recommended
approach. `FormHelper` works with both directly, showing error messages and
required markers and filling in submitted values.

If you still want to use `validateRequest()` for an HTML form, catch the
`ValidationException` and turn it into a `Form` with `toForm()`:

::: code-group

```php [src/Controller/ContactController.php]
use Cake\Form\Form;
use Cake\Validation\Validator;
use LordSimal\RequestValidation\Exception\ValidationException;

public function index()
{
    $form = new Form();

    if ($this->request->is('post')) {
        try {
            $data = $this->validateRequest(fn (Validator $validator) => $validator
                ->requirePresence('email')
                ->email('email')
                ->notEmptyString('message'));

            // Send the message ...
            $this->Flash->success('Thanks for your message.');

            return $this->redirect(['action' => 'index']);
        } catch (ValidationException $e) {
            $form = $e->toForm();
            $this->Flash->error('Please correct the errors below.');
        }
    }

    $this->set(compact('form'));
}
```

```php [templates/Contact/index.php]
<?= $this->Form->create($form) ?>
<?= $this->Form->control('email') ?>
<?= $this->Form->control('message', ['type' => 'textarea']) ?>
<?= $this->Form->button('Send') ?>
<?= $this->Form->end() ?>
```

:::

`toForm()` sets the validator and the errors on the form:

- `FormHelper` shows the error message below each invalid field.
- Fields that may not be empty are marked as required.
- The submitted values are filled in from the request data, as usual.

To populate an existing `Form` instance, pass it to `toForm()`:

```php
$form = $e->toForm(new ContactForm());
```

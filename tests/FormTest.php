<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests;

use DateTimeImmutable;
use Dom\HTMLDocument;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\form\FormControlInterface;
use uiawesome\html\field\Field;
use uiawesome\html\field\tests\provider\{ControlProvider, ThemeProvider};
use uiawesome\html\field\tests\support\{Account, Address, Email, Topic};
use uiawesome\html\form\TextArea;
use uiawesome\model\form\{Field as FieldData, Form, FormFactory};

use function array_map;
use function array_unique;
use function explode;
use function implode;
use function iterator_to_array;
use function preg_match_all;

/**
 * Unit tests for {@see Field} with the forms of `ui-awesome/model`, and for the references between its elements.
 *
 * {@see ControlProvider} for test case data providers.
 */
final class FormTest extends TestCase
{
    /**
     * Paths of the fields of the account.
     */
    private const array PATHS = [
        'email',
        'password',
        'address.city',
        'topic',
        'topics',
        'age',
        'birthday',
        'notes',
        'newsletter',
    ];

    public function testFormShowsAnObject(): void
    {
        $account = new Account(
            new Email('ada@example.com'),
            's3cret',
            new Address('London'),
            Topic::OFFERS,
            [Topic::NEWS],
            36,
            new DateTimeImmutable('1990-12-10'),
            "One\n\nTwo",
            false,
        );

        self::assertSame(
            <<<HTML
            <div>
            <label for="account-email">Email address</label>
            <input id="account-email" name="Account[email]" type="text" value="ada@example.com" aria-describedby="account-email-help" placeholder="name@example.com" required>
            <div id="account-email-help">
            We never share it.
            </div>
            </div>
            <div>
            <label for="account-password">Password</label>
            <input id="account-password" name="Account[password]" type="password" required>
            </div>
            <div>
            <label for="account-address-city">City</label>
            <input id="account-address-city" name="Account[address][city]" type="text" value="London" maxlength="40" required>
            </div>
            <div>
            <label for="account-topic">Topic</label>
            <select id="account-topic" name="Account[topic]" required>
            <option value="">
            </option>
            <option value="news">
            News
            </option>
            <option value="offers" selected>
            Offers &amp; &lt;deals&gt;
            </option>
            </select>
            </div>
            <fieldset>
            <legend>
            Topics
            </legend>
            <input name="Account[topics]" type="hidden" value="">
            <div id="account-topics">
            <input id="account-topics-0" name="Account[topics][]" type="checkbox" value="news" checked>
            <label for="account-topics-0">News</label>
            <input id="account-topics-1" name="Account[topics][]" type="checkbox" value="offers">
            <label for="account-topics-1">Offers &amp; &lt;deals&gt;</label>
            </div>
            </fieldset>
            <div>
            <label for="account-age">Age</label>
            <input id="account-age" name="Account[age]" type="number" value="36" max="120" min="18">
            </div>
            <div>
            <label for="account-birthday">Birthday</label>
            <input id="account-birthday" name="Account[birthday]" type="date" value="1990-12-10">
            </div>
            <div>
            <label for="account-notes">Notes</label>
            <textarea id="account-notes" name="Account[notes]">One

            Two</textarea>
            </div>
            <div>
            <input name="Account[newsletter]" type="hidden" value="0">
            <input id="account-newsletter" name="Account[newsletter]" type="checkbox" value="1">
            <label for="account-newsletter">Newsletter</label>
            </div>
            HTML,
            self::render(self::form()->fill($account)),
            'Value objects, enums and dates must have the text of the model.',
        );
    }

    public function testFormShowsTheErrorsOfTheItemsOfAList(): void
    {
        $form = new FormFactory()->create(Account::class)->submit(['Account' => ['topics' => ['news', 'none']]]);

        self::assertSame(
            <<<HTML
            <fieldset class="wrapper" aria-describedby="account-topics-error">
            <legend class="legend">
            Topics
            </legend>
            <input name="Account[topics]" type="hidden" value="">
            <div id="account-topics">
            <div class="choice">
            <input class="control_checkbox invalid" id="account-topics-0" name="Account[topics][]" type="checkbox" value="news" checked aria-invalid="true">
            <label class="choice_label" for="account-topics-0">News</label>
            </div>
            <div class="choice">
            <input class="control_checkbox invalid" id="account-topics-1" name="Account[topics][]" type="checkbox" value="offers" aria-invalid="true">
            <label class="choice_label" for="account-topics-1">Offers &amp; &lt;deals&gt;</label>
            </div>
            </div>
            <div class="error" id="account-topics-error">
            This value is not one of the options.
            </div>
            </fieldset>
            HTML,
            Field::tag()->theme(ThemeProvider::theme())->field($form->field('topics'))->render(),
            'One control shows the list, so it must show the errors of its items.',
        );
    }

    public function testFormWithTheWrongShapeShowsItsErrors(): void
    {
        $form = self::form()->submit(
            [
                'Account' => [
                    'email' => ['x'],
                    'password' => ['x'],
                    'address' => ['city' => ['x']],
                    'topic' => ['x'],
                    'topics' => 'x',
                    'age' => ['x'],
                    'birthday' => ['x'],
                    'notes' => ['x'],
                    'newsletter' => ['x'],
                ],
            ],
        );

        $html = self::render($form);

        self::assertCount(9, $form->errors(), 'Every value must have an error.');
        self::assertSame(9, preg_match_all('/<div id="[^"]+-error">/', $html), 'Every field must show its error.');
        self::assertStringNotContainsString('value="x"', $html, 'Array must not be shown as a value.');
    }

    /**
     * @param class-string<BaseTag&FormControlInterface> $control
     */
    #[DataProviderExternal(ControlProvider::class, 'classes')]
    public function testReferencesNameElementsOfTheField(string $control): void
    {
        $data = new FieldData('Sample[a]', 'Label', 'Help.', options: ['a' => 'A', 'b' => 'B'], errors: ['Wrong.']);

        $document = HTMLDocument::createFromString(
            '<!DOCTYPE html><title>Test</title><form>' . Field::tag()->field($data)->control($control) . '</form>',
        );

        $ids = array_map(
            static fn(object $element): string => (string) $element->getAttribute('id'),
            iterator_to_array($document->querySelectorAll('[id]')),
        );

        self::assertSame(array_unique($ids), $ids, 'Identifiers must be unique.');
        self::assertNotNull(
            $document->querySelector('[aria-describedby="sample-a-help sample-a-error"]'),
            'Hint and errors must describe the control or its group.',
        );

        foreach ($document->querySelectorAll('[aria-describedby]') as $element) {
            foreach (explode(' ', (string) $element->getAttribute('aria-describedby')) as $id) {
                self::assertContains($id, $ids, 'Description must exist.');
            }
        }

        foreach ($document->querySelectorAll('label') as $label) {
            $target = $document->getElementById((string) $label->getAttribute('for'));

            self::assertContains($target?->localName, ['input', 'select', 'textarea'], 'Label must name a control.');
        }
    }

    public function testRequestOfTheRenderedFormReachesTheObject(): void
    {
        $form = self::form()->submit(
            [
                'Account' => [
                    'email' => 'ada@example.com',
                    'password' => 's3cret',
                    'address' => ['city' => 'London'],
                    'topic' => 'news',
                    // hidden inputs of a list and of a checkbox without a choice
                    'topics' => '',
                    'newsletter' => '0',
                ],
            ],
        );

        self::assertTrue($form->isValid(), 'Hidden inputs must be valid input.');
        self::assertSame([], $form->data()->topics, 'Empty choice must give an empty list.');
        self::assertFalse($form->data()->newsletter, 'Unchecked box must replace a default of true.');
    }

    /**
     * @return Form<Account>
     */
    private static function form(): Form
    {
        return new FormFactory()->create(Account::class);
    }

    /**
     * @param Form<Account> $form
     */
    private static function render(Form $form): string
    {
        return implode(
            "\n",
            array_map(
                static fn(string $path): string => (
                    $path === 'notes'
                    ? Field::tag()->control(TextArea::class)
                    : Field::tag()
                )->field($form->field($path))->render(),
                self::PATHS,
            ),
        );
    }
}

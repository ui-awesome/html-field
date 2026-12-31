<?php

declare(strict_types=1);

namespace uiawesome\html\field\benchmarks;

use LogicException;
use PhpBench\Attributes\{BeforeMethods, Iterations, Revs, Warmup};
use uiawesome\html\field\{Field, FieldPart};
use uiawesome\html\form\{RadioList, TextArea};
use uiawesome\model\form\{Field as FieldData, InputType};
use uiawesome\theme\Theme;

use function strtolower;
use function substr_count;

/**
 * Measures the wall time of a form with twenty fields and of one text field, without the cost of the model.
 */
#[BeforeMethods('prepare')]
#[Iterations(10)]
#[Revs(200)]
#[Warmup(1)]
final readonly class FormBench
{
    /**
     * Data of the form.
     *
     * @var list<FieldData>
     */
    private array $form;
    /**
     * Data of one text field.
     */
    private FieldData $text;
    /**
     * Field with a theme.
     */
    private Field $themed;

    /**
     * Creates the data and the theme.
     */
    public function __construct()
    {
        $form = [];
        $options = [
            'cl' => 'Chile',
            'es' => 'Spain',
            'gb' => 'United Kingdom',
            'pe' => 'Peru',
            'us' => 'United States',
        ];

        for ($i = 0; $i < 13; $i++) {
            $form[] = new FieldData(
                "SignUp[text{$i}]",
                "Text {$i}",
                $i % 3 === 0 ? 'What we do with it.' : '',
                value: 'Ada Lovelace',
                errors: $i % 4 === 0 ? ['Check this value.'] : [],
            );
        }

        $form[] = new FieldData(
            'SignUp[age]',
            'Age',
            type: InputType::NUMBER,
            value: 36,
        );
        $form[] = new FieldData(
            'SignUp[birthday]',
            'Birthday',
            type: InputType::DATE,
            value: '1990-12-10',
        );
        $form[] = new FieldData(
            'SignUp[terms]',
            'Terms',
            type: InputType::CHECKBOX,
            value: true,
        );
        $form[] = new FieldData(
            'SignUp[newsletter]',
            'Newsletter',
            type: InputType::CHECKBOX,
        );
        $form[] = new FieldData(
            'SignUp[country]',
            'Country',
            type: InputType::SELECT,
            options: $options,
            value: 'pe',
        );
        $form[] = new FieldData(
            'SignUp[pay]',
            'Payment',
            options: [
                'card' => 'Card',
                'cash' => 'Cash',
            ],
        );
        $form[] = new FieldData(
            'SignUp[notes]',
            'Notes',
            value: "First\n\nSecond",
        );

        $this->form = $form;

        $this->text = new FieldData(
            'SignUp[name]',
            'Name',
            value: 'Ada Lovelace',
        );
        $this->themed = Field::tag()->theme(
            Theme::of(
                FieldPart::class,
                static fn(FieldPart $part): string => strtolower($part->name),
            ),
        );
    }

    /**
     * Renders the form without a theme.
     */
    public function benchForm(): void
    {
        $this->render(Field::tag());
    }

    /**
     * Renders the form with a theme that answers for every part.
     */
    public function benchThemedForm(): void
    {
        $this->render($this->themed);
    }

    /**
     * Renders one text field with a theme.
     */
    public function benchThemedText(): void
    {
        $this->themed->field($this->text)->render();
    }

    /**
     * Checks that the form has its twenty fields.
     */
    public function prepare(): void
    {
        if (substr_count($this->render($this->themed), 'class="wrapper"') !== 20) {
            throw new LogicException(
                'The form must have twenty fields.',
            );
        }
    }

    /**
     * Renders the form.
     */
    private function render(Field $field): string
    {
        $html = '';

        foreach ($this->form as $data) {
            $next = $field->field($data);

            $html .= match ($data->name) {
                'SignUp[notes]' => $next->control(TextArea::class),
                'SignUp[pay]' => $next->control(RadioList::class),
                default => $next,
            };
        }

        return $html;
    }
}

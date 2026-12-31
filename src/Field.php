<?php

declare(strict_types=1);

namespace uiawesome\html\field;

use LogicException;
use Override;
use uiawesome\html\core\attribute\global\HasGlobalAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\contracts\element\ContentInterface;
use uiawesome\html\core\contracts\form\{
    CheckedStateInterface,
    FormControlInterface,
    MultiValueInterface,
    PlaceholderInterface,
};
use uiawesome\html\core\contracts\RenderableInterface;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Block, Inline, Voids};
use uiawesome\html\core\mixin\{HasParts, HasTemplate};
use uiawesome\html\field\exception\Message;
use uiawesome\html\form\{
    AbstractChoiceList,
    AbstractInputDateTime,
    CheckboxList,
    ChoiceItem,
    InputCheckbox,
    InputDate,
    InputDateTimeLocal,
    InputFile,
    InputMonth,
    InputNumber,
    InputPassword,
    InputRadio,
    InputRange,
    InputText,
    InputTime,
    Option,
    RadioList,
    Select,
};
use uiawesome\html\helper\{Attributes, Enum, Naming, Template};
use uiawesome\model\attribute\Range;
use uiawesome\model\form\{Field as FieldData, InputType};

use function array_keys;
use function array_map;
use function filter_var;
use function implode;
use function is_array;
use function is_string;
use function str_contains;
use function trim;

/**
 * Renders a control with its label, hint and errors from the data of a form field.
 *
 * The attributes of the field are those of its control. A field does not change: every setter returns another one, so an
 * application can keep one field with its theme and give it the data of each form field.
 */
final class Field extends BaseTag
{
    use HasGlobalAttributes;
    use HasParts;
    use HasTemplate;

    /**
     * Order of the elements when the caller sets no template.
     */
    private const string DEFAULT_TEMPLATE = "{label}\n{control}\n{hint}\n{error}";

    /**
     * Control or its class, or `null` for the one that the type of the data suggests.
     *
     * @phpstan-var class-string<BaseTag&FormControlInterface>|FormControlInterface|null
     */
    private FormControlInterface|string|null $control = null;
    /**
     * Data of the form field, or `null` until {@see Field::field()} sets it.
     */
    private FieldData|null $data = null;
    /**
     * Whether the label contains the control.
     */
    private bool $enclosedByLabel = false;
    /**
     * Hint that replaces the one of the data, or `null` to keep it.
     */
    private RenderableInterface|string|null $hint = null;
    /**
     * Label that replaces the one of the data, or `null` to keep it.
     */
    private RenderableInterface|string|null $label = null;
    /**
     * Text or markup before the control.
     */
    private RenderableInterface|string $prefix = '';
    /**
     * Text or markup after the control.
     */
    private RenderableInterface|string $suffix = '';

    /**
     * Sets the control.
     *
     * Without this call the type of the data decides: a checkbox for a yes or no, a select for one choice, a list of
     * checkboxes for several, and an input of the matching type for any other value.
     *
     * The value always comes from the data, so a control never replaces what a person typed. Any other attribute of the
     * control wins over the one that the data suggests.
     *
     * @param FormControlInterface|string $control Class of the control, which receives the options of the data, or a
     * control that already has its own options.
     *
     * @return static New field with the control.
     *
     * @phpstan-param class-string<BaseTag&FormControlInterface>|FormControlInterface $control
     */
    public function control(FormControlInterface|string $control): static
    {
        $new = clone $this;
        $new->control = $control;

        return $new;
    }

    /**
     * Sets whether the label contains the control, or each control of a list.
     *
     * @param bool $value Whether to render the control inside its label.
     *
     * @return static New field with the position of the control.
     */
    public function enclosedByLabel(bool $value = true): static
    {
        $new = clone $this;
        $new->enclosedByLabel = $value;

        return $new;
    }

    /**
     * Sets the data of the form field: its name, value, texts and errors.
     *
     * @param FieldData $data Data from {@see \uiawesome\model\form\Form::field()}, or created from another form model.
     *
     * @return static New field with the data.
     */
    public function field(FieldData $data): static
    {
        $new = clone $this;
        $new->data = $data;

        return $new;
    }

    /**
     * Replaces the hint of the data.
     *
     * @param RenderableInterface|string $content Text, which is encoded, or markup, which is not. An empty text removes
     *
     * @return static New field with the hint.
     */
    public function hint(RenderableInterface|string $content): static
    {
        $new = clone $this;
        $new->hint = $content;

        return $new;
    }

    /**
     * Replaces the label of the data.
     *
     * @param RenderableInterface|string $content Text, which is encoded, or markup, which is not. An empty text removes
     * the element, and `aria-label` names the control with the label of the data.
     *
     * @return static New field with the label.
     */
    public function label(RenderableInterface|string $content): static
    {
        $new = clone $this;
        $new->label = $content;

        return $new;
    }

    /**
     * Sets attributes of a part.
     *
     * They win over those of the theme, whatever the order of the calls. Classes accumulate.
     *
     * @param FieldPart $part Part to change.
     * @param array|string $attributes Attributes indexed by name, where `null` removes the one of the theme, or CSS
     * classes.
     *
     * @return static New field with the attributes.
     *
     * @phpstan-param mixed[]|string $attributes
     */
    public function part(FieldPart $part, array|string $attributes): static
    {
        $new = clone $this;
        $new->parts[$part->name][] = is_string($attributes) ? ['class' => $attributes] : $attributes;

        return $new;
    }

    /**
     * Sets the content before the control, such as a currency.
     *
     * @param RenderableInterface|string $content Text, which is encoded, or markup, which is not and has no element of
     * its own.
     *
     * @return static New field with the prefix.
     */
    public function prefix(RenderableInterface|string $content): static
    {
        $new = clone $this;
        $new->prefix = $content;

        return $new;
    }

    /**
     * Sets the content after the control, such as a unit or a button.
     *
     * @param RenderableInterface|string $content Text, which is encoded, or markup, which is not and has no element of
     * its own.
     *
     * @return static New field with the suffix.
     */
    public function suffix(RenderableInterface|string $content): static
    {
        $new = clone $this;
        $new->suffix = $content;

        return $new;
    }

    /**
     * Indicates whether a theme can set an attribute of the control, which the control does not have already.
     *
     * @param string $name Attribute name.
     *
     * @return bool `false` for an attribute that the caller sets on the field or on its control.
     */
    #[Override]
    protected function isOpenToTheme(string $name): bool
    {
        return parent::isOpenToTheme($name)
            && ($this->control instanceof FormControlInterface === false
                || isset($this->control->getAttributes()[$name]) === false);
    }

    /**
     * Renders the field.
     *
     * @throws LogicException if the field has no data, or if its control cannot show the value.
     *
     * @return string Rendered field.
     */
    #[Override]
    protected function run(): string
    {
        $data = $this->data ?? throw new LogicException(Message::DATA_NOT_SET->getMessage());

        $control = $this->createControl($data);

        $attributes = Attributes::merge($control->getAttributes(), $this->attributes);

        $name = Enum::normalizeStringValue($attributes['name'] ?? $data->name);

        // the radio buttons of a group share the name, so the value makes each identifier unique
        $option = $control instanceof InputRadio ? Enum::normalizeStringValue($attributes['value'] ?? '') : '';

        $id = Enum::normalizeStringValue(
            $attributes['id'] ?? Naming::generateInputId('', $option === '' ? $name : "{$name}[{$option}]"),
        );

        $description = Enum::normalizeStringValue($attributes['aria-describedby'] ?? '');

        $template = $this->template === '' ? self::DEFAULT_TEMPLATE : $this->template;

        $tokens = [
            '{error}' => '',
            '{hint}' => '',
        ];

        $texts = [
            [
                '{hint}',
                FieldPart::HINT,
                "{$id}-help",
                Html::content($this->hint ?? $data->hint),
            ],
            [
                '{error}',
                FieldPart::ERROR,
                "{$id}-error",
                implode("<br>\n", array_map(Html::content(...), $data->errors)),
            ],
        ];

        foreach ($texts as [$token, $part, $partId, $content]) {
            if ($content !== '' && str_contains($template, $token)) {
                $partAttributes = $this->attributesOf([$part], ['id' => $partId]);

                $description .= ' ' . Enum::normalizeStringValue($partAttributes['id'] ?? '');
                $tokens[$token] = Html::element(
                    Block::DIV,
                    $content,
                    $partAttributes,
                    encode: false,
                );
            }
        }

        unset($attributes['aria-describedby']);

        $description = trim($description);

        $label = Html::content($this->label ?? $data->label);

        // A checkbox, a radio button and an enclosed control have the label with them. The legend of a list and any
        // other label need the token.
        $joined = $control instanceof AbstractChoiceList === false
            && ($control instanceof CheckedStateInterface || $this->enclosedByLabel);

        $aria = [
            'aria-describedby' => $description,
            'aria-invalid' => $data->errors === [] || $control instanceof InputRadio ? null : 'true',
            'aria-label' => $label !== '' && ($joined || str_contains($template, '{label}')) ? null : $data->label,
        ];

        if ($control instanceof AbstractChoiceList) {
            $tag = Block::FIELDSET;
            $wrapper = $control instanceof RadioList
                ? [...$aria, 'role' => 'radiogroup']
                : [...$aria, 'aria-invalid' => null];

            $rendered = $this->renderList(
                $control,
                $data,
                $name,
                [
                    'id' => $id,
                    ...$attributes,
                ],
            );

            if ($label !== '') {
                $label = Html::element(
                    Block::LEGEND,
                    $label,
                    $this->attributesOf([FieldPart::LEGEND]),
                    encode: false,
                );
            }
        } else {
            $tag = Block::DIV;

            $wrapper = [];

            $rendered = $this->renderControl(
                $control,
                $data,
                $name,
                [
                    'id' => $id,
                    ...$aria,
                    ...self::suggestAttributes($control, $data),
                    ...$attributes,
                ],
            );

            if ($control instanceof InputRange) {
                $rendered = self::wrap(
                    Inline::SPAN,
                    $this->attributesOf([FieldPart::RANGE]),
                    $rendered,
                );
            }

            [$label, $rendered] = $this->joinLabel(
                $label,
                $rendered,
                $id,
                $control instanceof CheckedStateInterface,
            );
        }

        $tokens['{control}'] = $this->joinAddons($rendered);

        $tokens['{label}'] = $label;

        return Html::element(
            $tag,
            Template::render($template, $tokens),
            $this->attributesOf([FieldPart::WRAPPER], $wrapper),
            encode: false,
        );
    }

    /**
     * Returns the control of the caller, or creates the one that the caller named or that the type suggests.
     *
     * @param FieldData $data Data of the form field.
     *
     * @throws LogicException if the data holds several values and no single control shows them.
     *
     * @return FormControlInterface Control with its options.
     */
    private function createControl(FieldData $data): FormControlInterface
    {
        $control = $this->control ?? match ($data->type) {
            InputType::CHECKBOX => InputCheckbox::class,
            InputType::DATE => InputDate::class,
            InputType::DATETIME_LOCAL => InputDateTimeLocal::class,
            InputType::FILE => InputFile::class,
            InputType::GROUP => throw new LogicException(
                Message::ONE_CONTROL_IS_NOT_ENOUGH->getMessage($data->name),
            ),
            InputType::MONTH => InputMonth::class,
            InputType::NUMBER => InputNumber::class,
            InputType::PASSWORD => InputPassword::class,
            InputType::SELECT => $data->multiple ? CheckboxList::class : Select::class,
            InputType::TEXT => InputText::class,
            InputType::TIME => InputTime::class,
        };

        if (is_string($control)) {
            $control = self::fillOptions($control::tag(), $data);
        }

        $takesSeveral = $control instanceof CheckboxList
            || $control instanceof InputFile
            || $control instanceof MultiValueInterface;

        return $data->multiple && $takesSeveral === false
            ? throw new LogicException(
                Message::ONE_CONTROL_IS_NOT_ENOUGH->getMessage($data->name),
            )
            : $control;
    }

    /**
     * Adds the options of the data to a control that offers a choice.
     *
     * @param FormControlInterface $control New control.
     * @param FieldData $data Data of the form field.
     *
     * @return FormControlInterface Control with its options.
     */
    private static function fillOptions(FormControlInterface $control, FieldData $data): FormControlInterface
    {
        $options = $data->options;

        if ($control instanceof AbstractChoiceList) {
            return $control->items(
                ...array_map(
                    static fn(int|string $value, string $label): ChoiceItem => ChoiceItem::tag()
                        ->label($label)
                        ->value($value),
                    array_keys($options),
                    $options,
                ),
            );
        }

        if ($control instanceof Select) {
            if ($data->multiple === false) {
                // the placeholder label option, which a required select must have
                $options = ['' => $options[''] ?? $data->placeholder] + $options;
            }

            return $control->options(
                ...array_map(
                    static fn(int|string $value, string $label): Option => Option::tag()
                        ->content($label)
                        ->value($value),
                    array_keys($options),
                    $options,
                ),
            );
        }

        return $control;
    }

    /**
     * Puts the prefix and the suffix beside the control.
     *
     * @param string $rendered Rendered control.
     *
     * @return string Rendered control with its prefix and suffix.
     */
    private function joinAddons(string $rendered): string
    {
        $prefix = $this->renderAddon(FieldPart::PREFIX, $this->prefix);
        $suffix = $this->renderAddon(FieldPart::SUFFIX, $this->suffix);

        return $prefix === '' && $suffix === ''
            ? $rendered
            : self::wrap(
                Block::DIV,
                $this->attributesOf([FieldPart::INPUT_GROUP]),
                Template::render(
                    "{prefix}\n{control}\n{suffix}",
                    ['{control}' => $rendered, '{prefix}' => $prefix, '{suffix}' => $suffix],
                ),
            );
    }

    /**
     * Joins the label with the control where they belong together.
     *
     * @param string $label Encoded text of the label.
     * @param string $rendered Rendered control.
     * @param string $id Identifier of the control.
     * @param bool $isChoice Whether the control is a checkbox or a radio button, whose label comes after it.
     *
     * @return array Rendered label, empty when it is part of the control, and the rendered control.
     *
     * @phpstan-return array{string, string}
     */
    private function joinLabel(string $label, string $rendered, string $id, bool $isChoice): array
    {
        if ($label !== '') {
            $attributes = $this->attributesOf(
                [$isChoice ? FieldPart::CHOICE_LABEL : FieldPart::LABEL],
                ['for' => $id],
            );

            if ($this->enclosedByLabel) {
                $content = $isChoice ? "\n{$rendered}\n{$label}\n" : "{$label}{$rendered}";

                $rendered = Html::inline(
                    Inline::LABEL,
                    $content,
                    $attributes,
                    encode: false,
                );

                $label = '';
            } else {
                $label = Html::inline(
                    Inline::LABEL,
                    $label,
                    $attributes,
                    encode: false,
                );
            }
        }

        return $isChoice
            ? [
                '',
                self::wrap(
                    Block::DIV,
                    $this->attributesOf([FieldPart::CHOICE]),
                    $label === '' ? $rendered : "{$rendered}\n{$label}",
                ),
            ]
            : [$label, $rendered];
    }

    /**
     * Returns the parts of a control: its kind, and the state of its value when the form was submitted.
     *
     * @param FormControlInterface $control Control of the field.
     * @param FieldData $data Data of the form field.
     *
     * @return array Parts of the control, or of each control of a list.
     *
     * @phpstan-return list<FieldPart>
     */
    private static function partsOf(FormControlInterface $control, FieldData $data): array
    {
        $kind = FieldPart::ofControl($control);

        return match (true) {
            $data->errors !== [] => [
                $kind,
                FieldPart::INVALID,
            ],
            $data->valid => [
                $kind,
                FieldPart::VALID,
            ],
            default => [$kind],
        };
    }

    /**
     * Renders the content beside the control.
     *
     * @param FieldPart $part Part of the element around a text.
     * @param RenderableInterface|string $content Text or markup.
     *
     * @return string Rendered content, or an empty string without content.
     */
    private function renderAddon(FieldPart $part, RenderableInterface|string $content): string
    {
        return is_string($content) && $content !== ''
            ? Html::inline(
                Inline::SPAN,
                $content,
                $this->attributesOf([$part]),
            )
            : Html::content($content);
    }

    /**
     * Renders a control with its value and its attributes.
     *
     * @param FormControlInterface $control Control to render.
     * @param FieldData $data Data of the form field.
     * @param string $name Name of the control.
     * @param array $attributes Attributes of the control.
     *
     * @return string Rendered control, after the hidden input that stands for an empty choice.
     *
     * @phpstan-param mixed[] $attributes
     */
    private function renderControl(
        FormControlInterface $control,
        FieldData $data,
        string $name,
        array $attributes,
    ): string {
        $hidden = '';

        if ($control instanceof InputCheckbox && $data->type === InputType::CHECKBOX) {
            $hidden = self::renderHidden($name, '0', $attributes);

            $control = $control->checked(filter_var($data->value, FILTER_VALIDATE_BOOL));

            $attributes += ['value' => '1'];
        } elseif ($control instanceof CheckedStateInterface) {
            $control = $control->checked(self::valueOf($data));
        } elseif ($control instanceof MultiValueInterface && ($attributes['multiple'] ?? null) === true) {
            $hidden = self::renderHidden($name, '', $attributes);

            $control = $control->value(self::valuesOf($data));

            $name = Naming::generateArrayableName($name);
        } elseif ($control instanceof MultiValueInterface) {
            $control = $control->value(self::valueOf($data));
        } elseif ($control instanceof ValueInterface && ($control instanceof InputPassword) === false) {
            $value = self::valueOf($data);

            $attributes['value'] = $value === '' ? null : $value;
        } elseif ($control instanceof ContentInterface) {
            // the content is the value only without the attribute: a button has both, and its content is its label
            $control = $control
                ->clearContent()
                ->content((string) self::valueOf($data));
        }

        $attributes['name'] = $name;

        // the control can have a value of its own, which the data removes when it has none
        return $hidden . $control
            ->attributes(
                [
                    'value' => null,
                    ...$this->attributesOf(self::partsOf($control, $data), $attributes),
                ],
            )
            ->render();
    }

    /**
     * Renders the hidden input that a browser sends when the person selects nothing.
     *
     * It comes before the control, so a selection replaces its value.
     *
     * @param string $name Name of the control.
     * @param string $value Value of an empty choice.
     * @param array $attributes Attributes of the control. The input belongs to the same form and is disabled with it.
     *
     * @return string Rendered input and a line break.
     *
     * @phpstan-param mixed[] $attributes
     */
    private static function renderHidden(string $name, string $value, array $attributes): string
    {
        return Html::void(
            Voids::INPUT,
            [
                'disabled' => $attributes['disabled'] ?? null,
                'form' => $attributes['form'] ?? null,
                'name' => $name,
                'type' => 'hidden',
                'value' => $value,
            ],
        ) . "\n";
    }

    /**
     * Renders a list of checkboxes or radio buttons with its selection.
     *
     * @param AbstractChoiceList $list List to render.
     * @param FieldData $data Data of the form field.
     * @param string $name Name of the list.
     * @param array $attributes Attributes of the list.
     *
     * @return string Rendered list, after the hidden input that stands for an empty choice.
     *
     * @phpstan-param mixed[] $attributes
     */
    private function renderList(AbstractChoiceList $list, FieldData $data, string $name, array $attributes): string
    {
        if ($list instanceof RadioList) {
            $hidden = '';
            $input = $data->required ? ['required' => true] : [];

            $selected = self::valueOf($data);
        } else {
            $hidden = self::renderHidden($name, '', $attributes);

            $input = $data->errors === [] ? [] : ['aria-invalid' => 'true'];

            $selected = self::valuesOf($data);
        }

        // The inputs belong to a form, not the element around them.
        $input['form'] = $attributes['form'] ?? null;

        $list = $list
            ->attributes(
                [
                    ...$attributes,
                    'aria-describedby' => null,
                    'form' => null,
                    'name' => $name,
                ],
            )
            ->checked($selected)
            ->itemAttributes(
                $this->attributesOf(
                    self::partsOf($list, $data),
                    Attributes::merge($input, $list->getItemAttributes()),
                ),
            )
            ->itemLabelAttributes($this->attributesOf([FieldPart::CHOICE_LABEL], $list->getItemLabelAttributes()));

        $choice = $this->attributesOf([FieldPart::CHOICE]);

        if ($choice !== []) {
            $list = $list
                ->itemContainerAttributes(Attributes::merge($choice, $list->getItemContainerAttributes()))
                ->itemContainerTag(Block::DIV);
        }

        return $hidden . ($this->enclosedByLabel
            ? $list->enclosedByLabel()
            : $list)->render();
    }

    /**
     * Returns the attributes that the data suggests, limited to those that HTML allows for the control.
     *
     * @param FormControlInterface $control Control of the field.
     * @param FieldData $data Data of the form field.
     *
     * @return array Attributes, `null` or an empty string where the control has none.
     *
     * @phpstan-return mixed[]
     */
    private static function suggestAttributes(FormControlInterface $control, FieldData $data): array
    {
        $isNumber = $control instanceof InputNumber || $control instanceof InputRange;
        $isText = $control instanceof PlaceholderInterface;

        $attributes = [
            'multiple' => $data->multiple ? true : null,
            'placeholder' => $isText ? $data->placeholder : null,
            'required' => $data->required && (
                $isText
                || $control instanceof AbstractInputDateTime
                || $control instanceof InputFile
                || $control instanceof InputRadio
                || $control instanceof MultiValueInterface
            ) ? true : null,
            'step' => match (true) {
                // a type that is not a number does not tell whether it has decimals, which a browser rejects by default
                $control instanceof InputNumber && $data->type !== InputType::NUMBER => 'any',
                $isNumber, $control instanceof AbstractInputDateTime => $data->step,
                default => null,
            },
        ];

        foreach ($data->constraints as $constraint) {
            if ($constraint instanceof Range) {
                // the range of a number limits its value, and the one of a text its characters
                $attributes += match (true) {
                    $isNumber && $data->type === InputType::NUMBER => [
                        'max' => $constraint->max,
                        'min' => $constraint->min,
                    ],
                    $isText && $isNumber === false && $data->type !== InputType::NUMBER => [
                        'maxlength' => $constraint->max,
                        'minlength' => $constraint->min,
                    ],
                    default => [],
                };
            }
        }

        return $attributes;
    }

    /**
     * Returns the value for a control that shows one.
     *
     * A request can send an array for any name, so an array for a single value counts as no value.
     *
     * @param FieldData $data Data of the form field.
     *
     * @return bool|float|int|string|null Value, or `null` for none.
     */
    private static function valueOf(FieldData $data): bool|float|int|string|null
    {
        $value = Enum::normalizeValue($data->value);

        return is_array($value)
            ? null
            : $value;
    }

    /**
     * Returns the values for a control that shows several.
     *
     * @param FieldData $data Data of the form field.
     *
     * @return array Values, empty for none.
     *
     * @phpstan-return mixed[]
     */
    private static function valuesOf(FieldData $data): array
    {
        $value = Enum::normalizeValue($data->value);

        return $value === null || $value === ''
            ? []
            : (array) $value;
    }
}

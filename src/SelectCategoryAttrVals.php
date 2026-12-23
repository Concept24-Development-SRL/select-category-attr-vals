<?php

namespace Concept24\SelectCategoryAttrVals;

use Illuminate\Support\Str;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;

class SelectCategoryAttrVals extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'select-category-attr-vals';

    public function jsonSerialize(): array
    {

        /** @phpstan-ignore-next-line */
        return with(app(NovaRequest::class), function ($request) {
            $value = $this->isValidNullValue($this->value) ? null : $this->value;

            return array_merge([
                'attribute'       => $this->attribute,
                'component'       => $this->component(),
                'compact'         => $this->compact,
                'displayedAs'     => $this->displayedAs,
                'fullWidth'       => $this->fullWidth,
                'helpText'        => $this->getHelpText(),
                'indexName'       => $this->name,
                'inline'          => $this->inline,
                'name'            => $this->name,
                'nullable'        => $this->nullable,
                'panel'           => $this->panel?->name,
                'placeholder'     => $this->placeholder,
                'prefixComponent' => true,
                'writable'        => $this->isWritable($request),
                'readonly'        => $this->isReadonly($request),
                'required'        => $this->isRequired($request),
                'sortable'        => $this->sortable,
                'sortableUriKey'  => $this->sortableUriKey(),
                'stacked'         => $this->stacked,
                'textAlign'       => $this->textAlign,
                'uniqueKey'       => sprintf(
                    '%s-%s-%s',
                    $this->attribute,
                    Str::slug($this->panel?->name ?? 'default'),
                    $this->component()
                ),
                'usesCustomizedDisplay' => $this->usesCustomizedDisplay,
                'validationKey'         => $this->validationKey(),
                'value'                 => $value ?? $this->resolveDefaultValue($request),
                'visible'               => $this->visible,
                'withLabel'             => $this->withLabel,
                'wrapping'              => $this->wrapping,
            ], $this->serializeDependentField($request), $this->meta());
        });
    }

    /**
     * Hydrate the given attribute on the model based on the incoming request.
     *
     * @return mixed
     */
    protected function fillAttributeFromRequest(NovaRequest $request, string $requestAttribute, object $model, string $attribute): void
    {

        if ($request->exists($requestAttribute)) {
            $value      = $request[$requestAttribute];
            $formValues = json_decode($request->$requestAttribute, true);

            $model->{$attribute} = $this->isValidNullValue($value) ? null : $formValues;

        }
    }
}

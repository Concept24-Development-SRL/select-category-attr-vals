<p align="center"><a href="https://www.concept24.ro" target="_blank"><img src="https://www.concept24.ro/images/settings/cRMRwgu8VIrFOtTQYJbAOzRkhV8jdMOL8Yy7qQcJ.png" width="400" alt="C24 CMS"></a></p>

# Select Category Attribute Values

A Laravel Nova field for choosing a category together with values of its attributes. The platform uses it to define which products a list shows.

> Part of the **C24CMS** e-commerce platform. The field works with the platform's own models and tables (listed under *Requirements*), so it is not a general purpose field.

## Requirements

| | Versions |
|---|---|
| PHP | 8.2 or newer |
| Laravel | 11 – 13 |
| Laravel Nova | 4 and 5 |
| Platform code | `App\Facades\ProductRepository::get_categories_with_attr_vals()` |

## Installation

```bash
composer require concept24/select-category-attr-vals
```

The service provider is discovered automatically; there is nothing to publish.

## Usage

```php
use Concept24\SelectCategoryAttrVals\SelectCategoryAttrVals;

SelectCategoryAttrVals::make(__('Category and attributes'), 'filter_by_categ_attr_vals')
    ->hideFromIndex(),
```

It can also be used inside a layout of a Flexible Content field.

The value is saved as an array, so the model attribute needs an `array` cast (or a Flexible Content field that keeps it).

## Options

The list of categories, attributes and values is loaded in the browser from a route under `/concept24/select-category-attr-vals`, available only to users logged in to Nova.

## Versions

| Version | Changes |
|---|---|
| 3.0.2 | Works on both Nova 4 and Nova 5 |
| 3.0.1 | Laravel 13; Nova 5 only |

## License

MIT

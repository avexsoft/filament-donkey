<div class="filament-hidden">

![Laravel Created By](https://banners.beyondco.de/Filament%20Donkey.jpeg?theme=light&packageManager=composer+require&packageName=avexsoft%2Ffilament-donkey&pattern=architect&style=style_2&description=&md=1&showWatermark=0&fontSize=75px&images=adjustments)

</div>

# Filament Donkey

[![Latest Version on Packagist](https://img.shields.io/packagist/v/avexsoft/filament-donkey.svg?style=flat-square)](https://packagist.org/packages/avexsoft/filament-donkey)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/avexsoft/filament-donkey/fix-php-code-style-issues.yml?branch=master&label=code%20style&style=flat-square)](https://github.com/avexsoft/filament-donkey/actions?query=workflow%3A"Fix+PHP+code+styling"+branch%3Amaster)
[![Total Downloads](https://img.shields.io/packagist/dt/avexsoft/filament-donkey.svg?style=flat-square)](https://packagist.org/packages/avexsoft/filament-donkey)

This plugin allows you to modify your Laravel config() in code/any environment without giving access to the .env file.

It's a filament ui to leverage this package [Donkey](https://github.com/avexsoft/donkey)

## Installation

### Step 1: Install the package via composer.

```bash
composer require avexsoft/filament-donkey
```


### Step 2: Add in AdminPanelProvider.php

```php
use Avexsoft\FilamentDonkey\FilamentDonkeyPlugin;

->plugins([
    FilamentDonkeyPlugin::make(),
])
```

## Usage

Using the power of [Donkey](https://github.com/avexsoft/donkey), this package make it easier to utilize filament ui conveniency to do such things:


### Modify Project Settings

Build your own custom project page setting using the `ConfigTextInput` and `ConfigToggle`
```php
<?php

namespace Avexsoft\FilamentDonkey\Filament\Pages;

use Avexsoft\FilamentDonkey\Filament\Forms\Components\ConfigTextInput;
use Avexsoft\FilamentDonkey\Filament\Forms\Components\ConfigToggle;
use Filament\Schemas\Components\Section;

class ProjectSettings extends ConfigurationPage
{
    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->statePath('data')
            ->schema([
                Section::make('Application')
                    ->aside()
                    ->description('Configuration for APP_xxx')
                    ->schema([
                        ConfigTextInput::make('app.name')
                            ->label('Application name'),
                        ConfigToggle::make('app.debug')
                            ->label('Application debug mode'),
                    ]),
            ]);
    }
}

```
<img width="1560" height="632" alt="image" src="https://github.com/user-attachments/assets/7974da13-2d24-432d-8235-24cc3cdd240a" />




### Register Settings from a Package

![alt text](image.png)
Any package can add its own settings to the `ProjectSettings` page without editing the page class. Register them in the package's `boot()` method using the `Settings` facade:

```php
use Avexsoft\FilamentDonkey\Facades\Settings;

public function boot(): void
{
    if (! class_exists(Settings::class)) {
        return;
    }

    Settings::group('Blog')
        ->section('General')
        ->attributes([
            'aside' => true,
            'description' => 'Blog configuration options',
        ])
        ->for('blog.enabled', 'toggle', [
            'label' => 'Enable blog',
            'helperText' => 'Show the blog on the public site',
        ])
        ->for('blog.title', 'text', [
            'label' => 'Blog title',
            'placeholder' => 'My Blog',
        ])
        ->section('Pagination')
        ->for('blog.per_page', 'text', [
            'label' => 'Posts per page',
            'inputMode' => 'numeric',
        ]);
}
```

- Each `group()` becomes a tab on the `ProjectSettings` page.
- Each `section()` becomes a `Section` inside that tab.
- `for($key, $type, $attributes)` registers a config key as a field. Supported types:
  - `toggle` → `ConfigToggle`
  - `text` → `ConfigTextInput`
  - `file-upload` → `ConfigFileUpload`
- `attributes()` on a section or field maps to Filament component methods, such as `label`, `helperText`, `placeholder`, `inputMode`, `aside`, and `description`.
- `attributes()` can also be chained after `for(...)`:
  ```php
  Settings::group('Blog')
      ->section('General')
      ->for('blog.enabled', 'toggle')
      ->attributes(['label' => 'Enable blog'])
      ->for('blog.title', 'text')
      ->attributes(['label' => 'Blog title']);
  ```
- Registrations are in-memory declarations made during boot; removing the package or its registration automatically removes its settings from the page.

### Override Config Using UI
- This page allows especially developer to add, override or modify config.
- `Config Key` is the key of the config e.g `app.name`, `app.debug`
- `Value` will be the desired value of the specific config
- `Is Masked` will obscured sensitive config fields
- `Is Active` make it possible to ignore a override config.

<img width="1570" height="612" alt="image" src="https://github.com/user-attachments/assets/f7458d5a-37d4-41e8-a651-73f8c0fe7d93" />



## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Avexsoft](https://www.avexsoft.com)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

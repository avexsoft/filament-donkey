<?php

namespace Avexsoft\FilamentDonkey\Facades;

use Avexsoft\FilamentDonkey\Settings\Group;
use Avexsoft\FilamentDonkey\SettingsManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Group group(string $name)
 * @method static array all()
 * @method static void flush()
 * @method static \Filament\Schemas\Components\Component makeFieldComponent(array $definition)
 * @method static \Filament\Schemas\Components\Section makeSectionComponent(string $name, array $definition)
 *
 * @see SettingsManager
 */
class Settings extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return SettingsManager::class;
    }
}

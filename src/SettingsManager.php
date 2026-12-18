<?php

namespace Avexsoft\FilamentDonkey;

use Avexsoft\FilamentDonkey\Filament\Forms\Components\ConfigFileUpload;
use Avexsoft\FilamentDonkey\Filament\Forms\Components\ConfigTextInput;
use Avexsoft\FilamentDonkey\Filament\Forms\Components\ConfigToggle;
use Avexsoft\FilamentDonkey\Settings\Group;
use Closure;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use InvalidArgumentException;

class SettingsManager
{
    /**
     * @var array<string, array<string, array{
     *     attributes: array,
     *     fields: array<string, array{key: string, type: mixed, attributes: array}>,
     * }>>
     */
    protected array $groups = [];

    /**
     * @return array<string, class-string<Component>>
     */
    public static function fieldTypes(): array
    {
        return [
            'toggle'      => ConfigToggle::class,
            'text'        => ConfigTextInput::class,
            'file-upload' => ConfigFileUpload::class,
        ];
    }

    public function group(string $name): Group
    {
        if (! isset($this->groups[$name])) {
            $this->groups[$name] = [];
        }

        return new Group($this, $name);
    }

    public function addSection(string $group, string $section): void
    {
        if (! isset($this->groups[$group][$section])) {
            $this->groups[$group][$section] = [
                'attributes' => [],
                'fields'     => [],
            ];
        }
    }

    public function addField(string $group, string $section, string $key, mixed $type, array $attributes = []): void
    {
        $this->groups[$group][$section]['fields'][$key] = [
            'key'        => $key,
            'type'       => $type,
            'attributes' => $attributes,
        ];
    }

    public function mergeFieldAttributes(string $group, string $section, string $key, array $attributes): void
    {
        if (! isset($this->groups[$group][$section]['fields'][$key])) {
            return;
        }

        $this->groups[$group][$section]['fields'][$key]['attributes'] = array_merge(
            $this->groups[$group][$section]['fields'][$key]['attributes'],
            $attributes,
        );
    }

    public function mergeSectionAttributes(string $group, string $section, array $attributes): void
    {
        if (! isset($this->groups[$group][$section])) {
            return;
        }

        $this->groups[$group][$section]['attributes'] = array_merge(
            $this->groups[$group][$section]['attributes'],
            $attributes,
        );
    }

    /**
     * @return array<string, array<string, array{
     *     attributes: array,
     *     fields: array<string, array{key: string, type: mixed, attributes: array}>,
     * }>>
     */
    public function all(): array
    {
        return $this->groups;
    }

    public function flush(): void
    {
        $this->groups = [];
    }

    /**
     * @param  array{attributes?: array, fields?: array}  $definition
     */
    public function makeSectionComponent(string $name, array $definition): Section
    {
        $section = Section::make($name);

        $this->applyAttributes($section, $definition['attributes'] ?? [], "section [{$name}]");

        $components = [];

        foreach ($definition['fields'] ?? [] as $field) {
            $components[] = $this->makeFieldComponent($field);
        }

        $section->schema($components);

        return $section;
    }

    /**
     * @param  array{key: string, type: mixed, attributes?: array}  $definition
     */
    public function makeFieldComponent(array $definition): Component
    {
        $type = $definition['type'] ?? 'text';

        $class = is_string($type) ? (static::fieldTypes()[$type] ?? null) : null;

        if ($class === null) {
            $typeName = is_scalar($type) ? (string) $type : get_debug_type($type);

            throw new InvalidArgumentException(
                "Unknown settings field type [{$typeName}] for key [{$definition['key']}]."
            );
        }

        $component = $class::make($definition['key']);

        $this->applyAttributes($component, $definition['attributes'] ?? [], $definition['key']);

        return $component;
    }

    protected function applyAttributes(Component $component, array $attributes, string $key): void
    {
        foreach ($attributes as $name => $value) {
            if (is_int($name) && $value instanceof Closure) {
                $value($component);

                continue;
            }

            if (! is_string($name)) {
                continue;
            }

            if (method_exists($component, $name)) {
                $component->{$name}($value);

                continue;
            }

            throw new InvalidArgumentException(
                "Unknown Filament component attribute [{$name}] for settings {$key}."
            );
        }
    }
}

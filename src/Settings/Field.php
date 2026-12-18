<?php

namespace Avexsoft\FilamentDonkey\Settings;

use Avexsoft\FilamentDonkey\SettingsManager;
use Closure;

class Field
{
    public function __construct(
        protected SettingsManager $settings,
        protected string $group,
        protected string $section,
        protected string $key,
    ) {
    }

    /**
     * @param  array<string, mixed>|Closure|string  $attributes
     */
    public function attributes(array|Closure|string $attributes, mixed $value = null): static
    {
        if ($attributes instanceof Closure) {
            $attributes = [$attributes];
        } elseif (is_string($attributes)) {
            $attributes = [$attributes => $value];
        }

        $this->settings->mergeFieldAttributes($this->group, $this->section, $this->key, $attributes);

        return $this;
    }

    public function for(string $key, mixed $type = 'text', array $attributes = []): self
    {
        return $this->settings->group($this->group)
            ->section($this->section)
            ->for($key, $type, $attributes);
    }

    public function section(string $name): Section
    {
        return $this->settings->group($this->group)->section($name);
    }

    public function group(string $name): Group
    {
        return $this->settings->group($name);
    }

    public function getKey(): string
    {
        return $this->key;
    }
}

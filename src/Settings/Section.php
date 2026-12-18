<?php

namespace Avexsoft\FilamentDonkey\Settings;

use Avexsoft\FilamentDonkey\SettingsManager;
use Closure;

class Section
{
    public function __construct(
        protected SettingsManager $settings,
        protected string $group,
        protected string $name,
    ) {
    }

    public function for(string $key, mixed $type = 'text', array $attributes = []): Field
    {
        $this->settings->addField($this->group, $this->name, $key, $type, $attributes);

        return new Field($this->settings, $this->group, $this->name, $key);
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

        $this->settings->mergeSectionAttributes($this->group, $this->name, $attributes);

        return $this;
    }

    public function section(string $name): self
    {
        return $this->settings->group($this->group)->section($name);
    }

    public function group(string $name): Group
    {
        return $this->settings->group($name);
    }

    public function getName(): string
    {
        return $this->name;
    }
}

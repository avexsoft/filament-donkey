<?php

namespace Avexsoft\FilamentDonkey\Settings;

use Avexsoft\FilamentDonkey\SettingsManager;

class Group
{
    public function __construct(
        protected SettingsManager $settings,
        protected string $name,
    ) {
    }

    public function section(string $name): Section
    {
        $this->settings->addSection($this->name, $name);

        return new Section($this->settings, $this->name, $name);
    }

    public function getName(): string
    {
        return $this->name;
    }
}

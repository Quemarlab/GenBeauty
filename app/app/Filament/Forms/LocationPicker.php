<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\Field;

/** Interactive map: managers click / search to set a shop or site position. Writes to the form's lat & lng fields. */
class LocationPicker extends Field
{
    protected string $view = 'filament.forms.location-picker';

    protected function setUp(): void
    {
        parent::setUp();
        $this->dehydrated(false)->columnSpanFull()->hiddenLabel();
    }
}

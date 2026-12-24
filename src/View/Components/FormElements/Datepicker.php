<?php

namespace Ndeblauw\BlueAdmin\View\Components\FormElements;

use DateTime;

class Datepicker extends Component
{
    const TEMPLATE = 'datepicker';
    public string $type;
    public ?DateTime $date;

    public function __construct(
        string $name,
        string $label = null,
        string $placeholder = null,
        string $comment = null,
        string $id = null,
        bool $required = false,
        bool $disabled = false,
        string $size = null,
        string $value = null,
        bool $onlyDate = false,
        bool $onlyTime = false
    ) {
        if ($onlyDate && $onlyTime) {
            abort(404, "You can't asign both onlyDate and onlyTime together...");
        }
        parent::__construct($name, $label, $placeholder, $id, $comment, $required, $size, $value, $disabled);

        $this->type = $onlyDate ? 'date' : ($onlyTime ? 'time' : 'datetime-local');

        $value = old($name, $this->value);
        $this->date = $value ? (date_create($value) ?: null) : null;
    }

}

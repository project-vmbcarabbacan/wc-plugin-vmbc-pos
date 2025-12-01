<?php

namespace VMBCPOS\Domain\ValueObjects;

use VMBCPOS\Domain\Exceptions\ValidationException;

class ID
{
    public int $value;

    public function __construct(int $value)
    {
        if ($value <= 0 || !$value) {
            throw new ValidationException('ID must be a positive integer and not empty.');
        }

        $this->value = $value;
    }

    public function value()
    {
        return $this->value;
    }

    public function equals(ID $other)
    {
        return $this->value == $other->value();
    }
}

<?php
/**
 * @package mizmoz/validate
 * @copyright Copyright 2018 Mizmoz Limited - Released under the MIT license
 * @see https://www.mizmoz.com/labs/validate
 */

namespace Mizmoz\Validate\Validator;

use Mizmoz\Validate\Chain;
use Mizmoz\Validate\Contract\GetAllowedEmptyTypes;
use Mizmoz\Validate\Contract\Result as ResultContract;
use Mizmoz\Validate\Contract\Validator;
use Mizmoz\Validate\Result;
use Mizmoz\Validate\Validator\Helper\Description;

/**
 * Class IsNullable
 *
 * Allow a value to be explicitly null while validating any non-null value with the wrapped validator.
 *
 * @package Mizmoz\Validate\Validator
 */
class IsNullable implements Validator, Validator\Description, GetAllowedEmptyTypes
{
    /**
     * @var Validator
     */
    private $validator;

    /**
     * IsNullable constructor.
     *
     * @param Validator $validator
     */
    public function __construct(Validator $validator)
    {
        $this->validator = $validator;
    }

    /**
     * @inheritdoc
     */
    public function validate($value) : ResultContract
    {
        if ($value === null) {
            return new Result(true, $value, 'isNullable');
        }

        return $this->validator->validate($value);
    }

    /**
     * @inheritDoc
     */
    public function getAllowedEmptyTypes() : array
    {
        return [null];
    }

    /**
     * @inheritDoc
     */
    public function getDescription()
    {
        $description = ($this->validator instanceof Chain
            ? $this->validator->getDescription()
            : Description::getDescription([$this->validator]));

        $description['isNullable'] = true;

        return $description;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return $this->getDescription();
    }
}

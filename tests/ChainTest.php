<?php
/**
 * @package mizmoz/validate
 * @copyright Copyright 2018 Mizmoz Limited - Released under the MIT license
 * @see https://www.mizmoz.com/labs/validate
 */

namespace Mizmoz\Validate\Tests;

use Mizmoz\Validate\Validate;
use Mizmoz\Validate\Validator\Helper\ValueWasNotSet;

class ChainTest extends TestCase
{
    public function testChainWillSkipNotSetItems()
    {
        $validate = Validate::isString()
            ->textIsLength(5, 10)
            ->numberIsRange(1, 5);

        // an unset value should pass through the chain without triggering validation errors
        $result = $validate->validate(new ValueWasNotSet());
        $this->assertTrue($result->isValid());
        $this->assertInstanceOf(ValueWasNotSet::class, $result->getValue());

        // a value that is set should still be validated by the chain
        $this->assertFalse($validate->validate('no')->isValid());
    }
}

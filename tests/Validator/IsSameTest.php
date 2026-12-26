<?php
/**
 * @package mizmoz/validate
 * @copyright Copyright 2018 Mizmoz Limited - Released under the MIT license
 * @see https://www.mizmoz.com/labs/validate
 */

namespace Mizmoz\Validate\Tests\Validator;

use Mizmoz\Validate\Validate;
use Mizmoz\Validate\Validator\Helper\Description;
use Mizmoz\Validate\Validator\Helper\ValueWasNotSet;
use Mizmoz\Validate\Validator\IsSame;

class IsSameTest extends ValidatorTestCaseAbstract
{
    public function testIsSame()
    {
        // valid item
        $this->assertTrue((new IsSame('hello'))->validate('hello')->isValid());
        $this->assertTrue((new IsSame('world'))->validate('world')->isValid());
        $this->assertTrue((new IsSame(123))->validate('123')->isValid());
        $this->assertTrue((new IsSame(''))->validate(false)->isValid());

        // invalid item
        $this->assertFalse((new IsSame('hello'))->validate('world')->isValid());
        $this->assertFalse((new IsSame('hello', true))->validate('world')->isValid());
        $this->assertFalse((new IsSame(123, true))->validate('123')->isValid());
        $this->assertFalse((new IsSame(31, true))->validate(null)->isValid());
        $this->assertFalse((new IsSame(false, true))->validate(null)->isValid());
    }

    /**
     * @inheritDoc
     */
    public function testDescription()
    {
        $this->assertEquals([
            'isSame' => [
                'match' => 'cheese',
                'strict' => false,
            ],
        ], Description::getDescription(new IsSame('cheese')));

        $this->assertEquals([
            'isSame' => [
                'match' => 123,
                'strict' => true,
            ],
        ], Description::getDescription(new IsSame(123, true)));
    }

    /**
     * Test the is required is behaving correctly.
     */
    public function testIsRequired()
    {
        $this->assertTrue(Validate::isSame('cheese')->validate('cheese')->isValid());
        $this->assertTrue(Validate::isSame('cheese')->validate(new ValueWasNotSet())->isValid());
        $this->assertFalse(Validate::isSame('cheese')->isRequired()->validate('')->isValid());
    }

    /**
     * Test serialisation
     */
    public function testJsonSerialize()
    {
        $this->assertEquals('{"match":"cheese","strict":false}', json_encode(new IsSame('cheese')));
        $this->assertEquals('{"match":123,"strict":true}', json_encode(new IsSame(123, true)));
    }
}

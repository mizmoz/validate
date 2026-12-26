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
use Mizmoz\Validate\Validator\IsOneOfType;

class IsOneOfTypeTest extends ValidatorTestCaseAbstract
{
    public function testIsOneOfType()
    {
        $validator = new IsOneOfType([
            Validate::isInteger(),
            Validate::isOneOf(['me'])
        ]);

        // valid item
        $this->assertTrue($validator->validate(123)->isValid());
        $this->assertTrue($validator->validate('me')->isValid());
        $this->assertTrue($validator->validate('1')->isValid());

        // invalid item
        $this->assertFalse($validator->validate('cheese')->isValid());
        $this->assertFalse($validator->validate([])->isValid());
        $this->assertFalse($validator->validate(false)->isValid());
        $this->assertFalse($validator->validate(null)->isValid());
        $this->assertFalse($validator->validate('')->isValid());
    }

    /**
     * @inheritDoc
     */
    public function testDescription()
    {
        // Basic validation
        $description = Description::getDescription(new IsOneOfType([
            Validate::isInteger(),
            Validate::isString(),
        ]));

        $this->assertEquals([
            'isOneOfType' => [
                [
                    'isInteger' => [
                        'strict' => false,
                    ],
                ],
                [

                    'isString' => [
                        'strict' => false,
                    ],
                ]
            ],
        ], $description);
    }

    /**
     * @inheritDoc
     */
    public function testIsRequired()
    {
        $validate = Validate::isOneOfType([
            Validate::isInteger(),
            Validate::isString(),
        ]);

        $this->assertTrue($validate->validate(123)->isValid());
        $this->assertTrue($validate->validate('cheese')->isValid());
        $this->assertTrue($validate->validate(new ValueWasNotSet())->isValid());

        // now set to required
        $validate->isRequired();
        $this->assertFalse($validate->validate(new ValueWasNotSet())->isValid());
        $this->assertFalse($validate->validate('')->isValid());
    }

    /**
     * @inheritDoc
     */
    public function testJsonSerialize()
    {
        $this->assertEquals(
            '[{"isInteger":{"strict":false}},{"isOneOf":{"allowed":["on","off"]}}]',
            json_encode(new IsOneOfType([
                Validate::isInteger(),
                Validate::isOneOf(['on', 'off']),
            ]))
        );

        $this->assertEquals(
            '{"isOneOfType":[{"isInteger":{"strict":false}},{"isOneOf":{"allowed":["on","off"]}}]}',
            json_encode(Validate::isOneOfType([
                Validate::isInteger(),
                Validate::isOneOf(['on', 'off']),
            ]))
        );
    }
}

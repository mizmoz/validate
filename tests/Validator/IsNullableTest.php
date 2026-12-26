<?php
/**
 * @package mizmoz/validate
 * @copyright Copyright 2018 Mizmoz Limited - Released under the MIT license
 * @see https://www.mizmoz.com/labs/validate
 */

namespace Mizmoz\Validate\Tests\Validator;

use Mizmoz\Validate\Validate;
use Mizmoz\Validate\Validator\Helper\ValueWasNotSet;
use Mizmoz\Validate\Validator\IsNullable;
use Mizmoz\Validate\Validator\IsShape;
use Mizmoz\Validate\Validator\IsString;

class IsNullableTest extends ValidatorTestCaseAbstract
{
    public function testIsNullable()
    {
        $validator = new IsNullable(new IsString());

        // null is valid
        $result = $validator->validate(null);
        $this->assertTrue($result->isValid());
        $this->assertNull($result->getValue());

        // non-null values are delegated
        $this->assertTrue($validator->validate('cheese')->isValid());
        $this->assertEquals('cheese', $validator->validate('cheese')->getValue());
        $this->assertTrue($validator->validate(new ValueWasNotSet())->isValid());
        $this->assertFalse($validator->validate(123)->isValid());
        $this->assertFalse($validator->validate([])->isValid());
    }

    public function testValidateHelperAndChainModifier()
    {
        $helper = Validate::isNullable(Validate::isString());
        $this->assertTrue($helper->validate(null)->isValid());
        $this->assertNull($helper->validate(null)->getValue());
        $this->assertTrue($helper->validate('cheese')->isValid());
        $this->assertFalse($helper->validate(123)->isValid());

        $chain = Validate::isString()->nullable();
        $this->assertTrue($chain->validate(null)->isValid());
        $this->assertNull($chain->validate(null)->getValue());
        $this->assertTrue($chain->validate('cheese')->isValid());
        $this->assertTrue($chain->validate(new ValueWasNotSet())->isValid());
        $this->assertFalse($chain->validate(123)->isValid());
    }

    public function testNullableInShapesAndArrays()
    {
        $validate = Validate::set([
            'name' => Validate::isString()->nullable(),
            'nickname' => Validate::isNullable(Validate::isString()),
        ]);

        $result = $validate->validate([
            'name' => null,
            'nickname' => null,
        ]);

        $this->assertTrue($result->isValid());
        $this->assertEquals([
            'name' => null,
            'nickname' => null,
        ], $result->getValue());

        // missing keys are still treated as missing
        $result = (new IsShape([
            'name' => Validate::isString()->nullable(),
        ]))->validate([]);
        $this->assertTrue($result->isValid());
        $this->assertEquals([], $result->getValue());

        $arrayValidator = Validate::isArrayOfType(Validate::isNullable(Validate::isString()));
        $result = $arrayValidator->validate(['a', null, 'b']);
        $this->assertTrue($result->isValid());
        $this->assertEquals(['a', null, 'b'], $result->getValue());
        $this->assertFalse($arrayValidator->validate(['a', 123])->isValid());
    }

    public function testNullableWithUnion()
    {
        $validator = Validate::isOneOfType([
            Validate::isInteger(),
            Validate::isString()->nullable(),
        ]);

        $this->assertTrue($validator->validate(123)->isValid());
        $this->assertTrue($validator->validate('cheese')->isValid());
        $this->assertTrue($validator->validate(null)->isValid());
        $this->assertFalse($validator->validate([])->isValid());
    }

    public function testNullIsNotReplacedByDefault()
    {
        $validator = Validate::isString()->nullable()->setDefault('cheese');

        $result = $validator->validate(null);
        $this->assertTrue($result->isValid());
        $this->assertNull($result->getValue());

        $result = $validator->validate(new ValueWasNotSet());
        $this->assertTrue($result->isValid());
        $this->assertEquals('cheese', $result->getValue());
    }

    /**
     * @inheritDoc
     */
    public function testDescription()
    {
        $this->assertEquals([
            'isString' => [
                'strict' => false,
            ],
            'isNullable' => true,
        ], Validate::isString()->nullable()->getDescription());

        $this->assertEquals([
            'isString' => [
                'strict' => false,
            ],
            'isNullable' => true,
        ], Validate::isNullable(Validate::isString())->getDescription());

        $this->assertEquals([
            'isString' => [
                'strict' => false,
            ],
            'isRequired' => true,
            'isNullable' => true,
        ], Validate::isString()->nullable()->isRequired()->getDescription());

        $this->assertEquals([
            'isString' => [
                'strict' => false,
            ],
            'isRequired' => true,
            'isNullable' => true,
        ], Validate::isNullable(Validate::isString())->isRequired()->getDescription());

        $this->assertEquals([
            'isString' => [
                'strict' => false,
            ],
            'isNullable' => true,
        ], (new IsNullable(new IsString()))->getDescription());

        $validate = Validate::set([
            'name' => Validate::isString()->nullable(),
        ]);

        $this->assertEquals([
            'name' => [
                'isString' => [
                    'strict' => false,
                ],
                'isNullable' => true,
            ],
        ], $validate->getDescription());
    }

    /**
     * @inheritDoc
     */
    public function testIsRequired()
    {
        $validator = Validate::isString()->nullable()->isRequired();
        $this->assertTrue($validator->validate('cheese')->isValid());
        $this->assertTrue($validator->validate(null)->isValid());
        $this->assertFalse($validator->validate(new ValueWasNotSet())->isValid());
        $this->assertFalse($validator->validate('')->isValid());

        $validator = Validate::isNullable(Validate::isString())->isRequired();
        $this->assertTrue($validator->validate('cheese')->isValid());
        $this->assertTrue($validator->validate(null)->isValid());
        $this->assertFalse($validator->validate(new ValueWasNotSet())->isValid());
        $this->assertFalse($validator->validate('')->isValid());

        $validator = Validate::isNullable(Validate::isString()->isRequired());
        $this->assertTrue($validator->validate(null)->isValid());
        $this->assertFalse($validator->validate(new ValueWasNotSet())->isValid());

        $validator = Validate::isString()->isRequired()->nullable();
        $this->assertTrue($validator->validate(null)->isValid());
        $this->assertFalse($validator->validate(new ValueWasNotSet())->isValid());
    }

    /**
     * @inheritDoc
     */
    public function testJsonSerialize()
    {
        $this->assertEquals(
            '{"isString":{"strict":false},"isNullable":true}',
            json_encode(new IsNullable(new IsString()))
        );

        $this->assertEquals(
            '{"isString":{"strict":false},"isNullable":true}',
            json_encode(Validate::isString()->nullable())
        );
    }
}

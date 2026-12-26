<?php
/**
 * @package mizmoz/validate
 * @copyright Copyright 2018 Mizmoz Limited - Released under the MIT license
 * @see https://www.mizmoz.com/labs/validate
 */

namespace Mizmoz\Validate\Tests;

use Mizmoz\Validate\Contract\Result as ResultContract;
use Mizmoz\Validate\Contract\Validator;
use Mizmoz\Validate\Exception\InvalidHelperTypeException;
use Mizmoz\Validate\Result;
use Mizmoz\Validate\Validator\IsSame;
use Mizmoz\Validate\ValidatorFactory;

class ValidatorFactoryTest extends TestCase
{
    public function testAddCustomHelperCallback()
    {
        // Create a new validator resolver
        ValidatorFactory::setHelper('isIan', function () : Validator {
            return new class () implements Validator {
                public function validate($value) : ResultContract
                {
                    return new Result(
                        $value === 'Ian',
                        $value
                    );
                }
            };
        });

        // Test the validator works
        $validator = ValidatorFactory::__callStatic('isIan', []);
        $this->assertInstanceOf(Validator::class, $validator);
        $this->assertTrue($validator->validate('Ian')->isValid());

        // not Ian
        $this->assertFalse($validator->validate('Bob')->isValid());
    }

    /**
     * Add some custom validators
     */
    public function testAddCustomHelperClass()
    {
        ValidatorFactory::setHelperClass('isAnotherSame', IsSame::class);

        // Test the validator works
        $validator = ValidatorFactory::__callStatic('isAnotherSame', ['cheese']);
        $this->assertInstanceOf(Validator::class, $validator);
        $this->assertTrue($validator->validate('cheese')->isValid());

        // not Ian
        $this->assertFalse($validator->validate('dogs')->isValid());

        // test extra arguments are passed correctly
        $validator = ValidatorFactory::__callStatic('isAnotherSame', [0]);
        $this->assertInstanceOf(Validator::class, $validator);
        $this->assertTrue($validator->validate(false)->isValid());

        $validator = ValidatorFactory::__callStatic('isAnotherSame', [0, true]);
        $this->assertInstanceOf(Validator::class, $validator);
        $this->assertFalse($validator->validate(false)->isValid());
    }

    /**
     * Check we're not able to add bad helpers to the list
     *
     * @dataProvider invalidHelperProvider
     */
    public function testAddCustomHelperValidation(mixed $helper): void
    {
        $this->expectException(\TypeError::class);
        call_user_func([ValidatorFactory::class, 'setHelper'], 'isIan', $helper);
    }

    public static function invalidHelperProvider(): array
    {
        return [
            'null' => [null],
            'false' => [false],
            'empty string' => [''],
            'result object' => [new Result(true, true)],
        ];
    }

    /**
     * Check the helper callback must return a valid helper type
     *
     * @dataProvider invalidHelperReturnProvider
     */
    public function testAddCustomHelperReturnTypeValidation(callable $helper): void
    {
        $this->expectException(InvalidHelperTypeException::class);
        ValidatorFactory::setHelper('isInvalidHelper', $helper);
    }

    public static function invalidHelperReturnProvider(): array
    {
        return [
            'no return type' => [function () {
            }],
            'invalid return type' => [function (): string {
                return 'invalid';
            }],
        ];
    }

    /**
     * Test the ability to mock the results of a validator
     */
    public function testMocking()
    {
        // Mock the IsReCaptcha item once and return a passed result with ok-value set
        ValidatorFactory::mock('isReCaptcha')
            ->valid()
            ->value('ok-value')
            ->message('hurray');

        /** @var Result $result */
        $result = ValidatorFactory::isReCaptcha('test-secret')->validate('this-is-a-test');

        $this->assertTrue($result->isValid());
        $this->assertSame('ok-value', $result->getValue());
        $this->assertSame('isReCaptcha', $result->getName());
        $this->assertSame(['isReCaptcha' => 'hurray'], $result->getMessages());

        // Perform test again... we should get the same result
        $result = ValidatorFactory::isReCaptcha('test-secret')->validate('this-is-a-test');
        $this->assertTrue($result->isValid());
    }

    /**
     * Mock should only exist for a single call
     */
    public function testMockingOnce()
    {
        // Mock the isString item once and return a passed result with ok-value set
        ValidatorFactory::mock('isString')
            ->valid(false)
            ->value('fail-value')
            ->message('boo')
            ->once();

        /** @var Result $result */
        $result = ValidatorFactory::isString()->validate('this-is-a-test');
        $this->assertFalse($result->isValid());
        $this->assertSame('fail-value', $result->getValue());
        $this->assertSame('isString', $result->getName());
        $this->assertSame(['isString' => 'boo'], $result->getMessages());

        // this should return true now as we're calling the original validator
        $result = ValidatorFactory::isString()->validate('this-is-a-test');
        $this->assertTrue($result->isValid());
        $this->assertSame('this-is-a-test', $result->getValue());
        $this->assertSame('isString', $result->getName());
        $this->assertSame([], $result->getMessages());
    }
}

<?php
/**
 * @package mizmoz/validate
 * @copyright Copyright 2018 Mizmoz Limited - Released under the MIT license
 * @see https://www.mizmoz.com/labs/validate
 */

namespace Mizmoz\Validate\Tests\Helper;

class Printer
{
    public static bool $die = false;

    public static bool $echo = false;

    /**
     * Log the item
     */
    public static function log(): void
    {
        if (static::$echo) {
            $e = new \Exception();
            $trace = $e->getTrace();

            echo $trace[0]['line'] . ':' . $trace[0]['file'] . PHP_EOL;

            call_user_func_array('var_dump', func_get_args());
        }

        if (static::$die) {
            exit;
        }
    }

    /**
     * Echo the next time log is called
     */
    public static function echoNext(): void
    {
        static::$die = false;
        static::$echo = true;
    }

    /**
     * Stop the next time log is called
     *
     */
    public static function stopNext(): void
    {
        static::$die = true;
        static::$echo = true;
    }
}

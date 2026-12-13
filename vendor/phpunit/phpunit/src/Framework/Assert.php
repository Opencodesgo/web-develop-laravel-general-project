<?php declare(strict_types=1);

/**
 * PHPUnit，框架，Assert
 */

/*
 * This file is part of PHPUnit.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\Framework;

use const DEBUG_BACKTRACE_IGNORE_ARGS;
use const PHP_EOL;
use function array_shift;
use function array_unshift;
use function assert;
use function class_exists;
use function count;
use function debug_backtrace;
use function explode;
use function file_get_contents;
use function func_get_args;
use function implode;
use function interface_exists;
use function is_array;
use function is_bool;
use function is_int;
use function is_iterable;
use function is_object;
use function is_string;
use function preg_match;
use function preg_split;
use function sprintf;
use function strpos;
use ArrayAccess;
use Countable;
use DOMAttr;
use DOMDocument;
use DOMElement;
use Generator;
use PHPUnit\Framework\Constraint\ArrayHasKey;
use PHPUnit\Framework\Constraint\Callback;
use PHPUnit\Framework\Constraint\ClassHasAttribute;
use PHPUnit\Framework\Constraint\ClassHasStaticAttribute;
use PHPUnit\Framework\Constraint\Constraint;
use PHPUnit\Framework\Constraint\Count;
use PHPUnit\Framework\Constraint\DirectoryExists;
use PHPUnit\Framework\Constraint\FileExists;
use PHPUnit\Framework\Constraint\GreaterThan;
use PHPUnit\Framework\Constraint\IsAnything;
use PHPUnit\Framework\Constraint\IsEmpty;
use PHPUnit\Framework\Constraint\IsEqual;
use PHPUnit\Framework\Constraint\IsEqualCanonicalizing;
use PHPUnit\Framework\Constraint\IsEqualIgnoringCase;
use PHPUnit\Framework\Constraint\IsEqualWithDelta;
use PHPUnit\Framework\Constraint\IsFalse;
use PHPUnit\Framework\Constraint\IsFinite;
use PHPUnit\Framework\Constraint\IsIdentical;
use PHPUnit\Framework\Constraint\IsInfinite;
use PHPUnit\Framework\Constraint\IsInstanceOf;
use PHPUnit\Framework\Constraint\IsJson;
use PHPUnit\Framework\Constraint\IsNan;
use PHPUnit\Framework\Constraint\IsNull;
use PHPUnit\Framework\Constraint\IsReadable;
use PHPUnit\Framework\Constraint\IsTrue;
use PHPUnit\Framework\Constraint\IsType;
use PHPUnit\Framework\Constraint\IsWritable;
use PHPUnit\Framework\Constraint\JsonMatches;
use PHPUnit\Framework\Constraint\LessThan;
use PHPUnit\Framework\Constraint\LogicalAnd;
use PHPUnit\Framework\Constraint\LogicalNot;
use PHPUnit\Framework\Constraint\LogicalOr;
use PHPUnit\Framework\Constraint\LogicalXor;
use PHPUnit\Framework\Constraint\ObjectEquals;
use PHPUnit\Framework\Constraint\ObjectHasAttribute;
use PHPUnit\Framework\Constraint\ObjectHasProperty;
use PHPUnit\Framework\Constraint\RegularExpression;
use PHPUnit\Framework\Constraint\SameSize;
use PHPUnit\Framework\Constraint\StringContains;
use PHPUnit\Framework\Constraint\StringEndsWith;
use PHPUnit\Framework\Constraint\StringMatchesFormatDescription;
use PHPUnit\Framework\Constraint\StringStartsWith;
use PHPUnit\Framework\Constraint\TraversableContainsEqual;
use PHPUnit\Framework\Constraint\TraversableContainsIdentical;
use PHPUnit\Framework\Constraint\TraversableContainsOnly;
use PHPUnit\Util\Type;
use PHPUnit\Util\Xml;
use PHPUnit\Util\Xml\Loader as XmlLoader;

/**
 * @no-named-arguments Parameter names are not covered by the backward compatibility promise for PHPUnit
 */
abstract class Assert
{
    /**
     * @var int
     */
    private static $count = 0;

    /**
     * Asserts that an array has a specified key.
	 * 断言数组是否具有指定的键
     *
     * @param int|string        $key
     * @param array|ArrayAccess $array
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws Exception
     * @throws ExpectationFailedException
     */
    public static function assertArrayHasKey($key, $array, string $message = ''): void
    {
        if (!(is_int($key) || is_string($key))) {
            throw InvalidArgumentException::create(
                1,
                'integer or string',
            );
        }

        if (!(is_array($array) || $array instanceof ArrayAccess)) {
            throw InvalidArgumentException::create(
                2,
                'array or ArrayAccess',
            );
        }

        $constraint = new ArrayHasKey($key);

        static::assertThat($array, $constraint, $message);
    }

    /**
     * Asserts that an array does not have a specified key.
	 * 断言数组没有指定的键
     *
     * @param int|string        $key
     * @param array|ArrayAccess $array
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws Exception
     * @throws ExpectationFailedException
     */
    public static function assertArrayNotHasKey($key, $array, string $message = ''): void
    {
        if (!(is_int($key) || is_string($key))) {
            throw InvalidArgumentException::create(
                1,
                'integer or string',
            );
        }

        if (!(is_array($array) || $array instanceof ArrayAccess)) {
            throw InvalidArgumentException::create(
                2,
                'array or ArrayAccess',
            );
        }

        $constraint = new LogicalNot(
            new ArrayHasKey($key),
        );

        static::assertThat($array, $constraint, $message);
    }

    /**
     * Asserts that a haystack contains a needle.
	 * 断言干草堆中有一根针
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws Exception
     * @throws ExpectationFailedException
     */
    public static function assertContains($needle, iterable $haystack, string $message = ''): void
    {
        $constraint = new TraversableContainsIdentical($needle);

        static::assertThat($haystack, $constraint, $message);
    }

    public static function assertContainsEquals($needle, iterable $haystack, string $message = ''): void
    {
        $constraint = new TraversableContainsEqual($needle);

        static::assertThat($haystack, $constraint, $message);
    }

    /**
     * Asserts that a haystack does not contain a needle.
	 * 断言干草堆中没有针
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws Exception
     * @throws ExpectationFailedException
     */
    public static function assertNotContains($needle, iterable $haystack, string $message = ''): void
    {
        $constraint = new LogicalNot(
            new TraversableContainsIdentical($needle),
        );

        static::assertThat($haystack, $constraint, $message);
    }

    public static function assertNotContainsEquals($needle, iterable $haystack, string $message = ''): void
    {
        $constraint = new LogicalNot(new TraversableContainsEqual($needle));

        static::assertThat($haystack, $constraint, $message);
    }

    /**
     * Asserts that a haystack contains only values of a given type.
	 * 断言haystack只包含给定类型的值
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertContainsOnly(string $type, iterable $haystack, ?bool $isNativeType = null, string $message = ''): void
    {
        if ($isNativeType === null) {
            $isNativeType = Type::isType($type);
        }

        static::assertThat(
            $haystack,
            new TraversableContainsOnly(
                $type,
                $isNativeType,
            ),
            $message,
        );
    }

    /**
     * Asserts that a haystack contains only instances of a given class name.
	 * 断言haystack只包含给定类名的实例
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertContainsOnlyInstancesOf(string $className, iterable $haystack, string $message = ''): void
    {
        static::assertThat(
            $haystack,
            new TraversableContainsOnly(
                $className,
                false,
            ),
            $message,
        );
    }

    /**
     * Asserts that a haystack does not contain only values of a given type.
	 * 断言haystack不包含给定类型的值
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertNotContainsOnly(string $type, iterable $haystack, ?bool $isNativeType = null, string $message = ''): void
    {
        if ($isNativeType === null) {
            $isNativeType = Type::isType($type);
        }

        static::assertThat(
            $haystack,
            new LogicalNot(
                new TraversableContainsOnly(
                    $type,
                    $isNativeType,
                ),
            ),
            $message,
        );
    }

    /**
     * Asserts the number of elements of an array, Countable or Traversable.
	 * 断言数组的元素的数量,可数的或可穿越的。
     *
     * @param Countable|iterable $haystack
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws Exception
     * @throws ExpectationFailedException
     */
    public static function assertCount(int $expectedCount, $haystack, string $message = ''): void
    {
        if ($haystack instanceof Generator) {
            self::createWarning('Passing an argument of type Generator for the $haystack parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }

        if (!$haystack instanceof Countable && !is_iterable($haystack)) {
            throw InvalidArgumentException::create(2, 'countable or iterable');
        }

        static::assertThat(
            $haystack,
            new Count($expectedCount),
            $message,
        );
    }

    /**
     * Asserts the number of elements of an array, Countable or Traversable.
	 * 断言数组的元素的数量,可数的或可穿越的。
     *
     * @param Countable|iterable $haystack
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws Exception
     * @throws ExpectationFailedException
     */
    public static function assertNotCount(int $expectedCount, $haystack, string $message = ''): void
    {
        if ($haystack instanceof Generator) {
            self::createWarning('Passing an argument of type Generator for the $haystack parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }

        if (!$haystack instanceof Countable && !is_iterable($haystack)) {
            throw InvalidArgumentException::create(2, 'countable or iterable');
        }

        $constraint = new LogicalNot(
            new Count($expectedCount),
        );

        static::assertThat($haystack, $constraint, $message);
    }

    /**
     * Asserts that two variables are equal.
	 * 断言两个变量是否相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertEquals($expected, $actual, string $message = ''): void
    {
        $constraint = new IsEqual($expected);

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are equal (canonicalizing).
	 * 断言两个变量相等（规范化）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertEqualsCanonicalizing($expected, $actual, string $message = ''): void
    {
        $constraint = new IsEqualCanonicalizing($expected);

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are equal (ignoring case).
	 * 断言两个变量相等(忽略大小写)
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertEqualsIgnoringCase($expected, $actual, string $message = ''): void
    {
        $constraint = new IsEqualIgnoringCase($expected);

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are equal (with delta).
	 * 断言两个变量相等（用delta）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertEqualsWithDelta($expected, $actual, float $delta, string $message = ''): void
    {
        $constraint = new IsEqualWithDelta(
            $expected,
            $delta,
        );

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are not equal.
	 * 断言两个变量不相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertNotEquals($expected, $actual, string $message = ''): void
    {
        $constraint = new LogicalNot(
            new IsEqual($expected),
        );

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are not equal (canonicalizing).
	 * 断言两个变量不相等（规范化）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertNotEqualsCanonicalizing($expected, $actual, string $message = ''): void
    {
        $constraint = new LogicalNot(
            new IsEqualCanonicalizing($expected),
        );

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are not equal (ignoring case).
	 * 断言两个变量不相等（忽略大小写）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertNotEqualsIgnoringCase($expected, $actual, string $message = ''): void
    {
        $constraint = new LogicalNot(
            new IsEqualIgnoringCase($expected),
        );

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * Asserts that two variables are not equal (with delta).
	 * 断言两个变量不相等（用delta）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertNotEqualsWithDelta($expected, $actual, float $delta, string $message = ''): void
    {
        $constraint = new LogicalNot(
            new IsEqualWithDelta(
                $expected,
                $delta,
            ),
        );

        static::assertThat($actual, $constraint, $message);
    }

    /**
     * @throws ExpectationFailedException
     */
    public static function assertObjectEquals(object $expected, object $actual, string $method = 'equals', string $message = ''): void
    {
        static::assertThat(
            $actual,
            static::objectEquals($expected, $method),
            $message,
        );
    }

    /**
     * Asserts that a variable is empty.
	 * 断言变量为空
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @psalm-assert empty $actual
     */
    public static function assertEmpty($actual, string $message = ''): void
    {
        if ($actual instanceof Generator) {
            self::createWarning('Passing an argument of type Generator for the $actual parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }

        static::assertThat($actual, static::isEmpty(), $message);
    }

    /**
     * Asserts that a variable is not empty.
	 * 断言变量不是空的
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @psalm-assert !empty $actual
     */
    public static function assertNotEmpty($actual, string $message = ''): void
    {
        if ($actual instanceof Generator) {
            self::createWarning('Passing an argument of type Generator for the $actual parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }

        static::assertThat($actual, static::logicalNot(static::isEmpty()), $message);
    }

    /**
     * Asserts that a value is greater than another value.
	 * 断言一个值是否大于另一个值
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertGreaterThan($expected, $actual, string $message = ''): void
    {
        static::assertThat($actual, static::greaterThan($expected), $message);
    }

    /**
     * Asserts that a value is greater than or equal to another value.
	 * 断言一个值是否大于或等于另一个值
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertGreaterThanOrEqual($expected, $actual, string $message = ''): void
    {
        static::assertThat(
            $actual,
            static::greaterThanOrEqual($expected),
            $message,
        );
    }

    /**
     * Asserts that a value is smaller than another value.
	 * 断言一个值小于另一个值
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertLessThan($expected, $actual, string $message = ''): void
    {
        static::assertThat($actual, static::lessThan($expected), $message);
    }

    /**
     * Asserts that a value is smaller than or equal to another value.
	 * 断言值小于或等于另一个值
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertLessThanOrEqual($expected, $actual, string $message = ''): void
    {
        static::assertThat($actual, static::lessThanOrEqual($expected), $message);
    }

    /**
     * Asserts that the contents of one file is equal to the contents of another
     * file.
	 * 断言一个文件的内容与另一个文件的内容相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileEquals(string $expected, string $actual, string $message = ''): void
    {
        static::assertFileExists($expected, $message);
        static::assertFileExists($actual, $message);

        $constraint = new IsEqual(file_get_contents($expected));

        static::assertThat(file_get_contents($actual), $constraint, $message);
    }

    /**
     * Asserts that the contents of one file is equal to the contents of another
     * file (canonicalizing).
	 * 断言一个文件的内容等于另一个文件的内容（进行规范化）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileEqualsCanonicalizing(string $expected, string $actual, string $message = ''): void
    {
        static::assertFileExists($expected, $message);
        static::assertFileExists($actual, $message);

        $constraint = new IsEqualCanonicalizing(
            file_get_contents($expected),
        );

        static::assertThat(file_get_contents($actual), $constraint, $message);
    }

    /**
     * Asserts that the contents of one file is equal to the contents of another
     * file (ignoring case).
	 * 断言一个文件的内容与另一个文件的内容相等（忽略大小写）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileEqualsIgnoringCase(string $expected, string $actual, string $message = ''): void
    {
        static::assertFileExists($expected, $message);
        static::assertFileExists($actual, $message);

        $constraint = new IsEqualIgnoringCase(file_get_contents($expected));

        static::assertThat(file_get_contents($actual), $constraint, $message);
    }

    /**
     * Asserts that the contents of one file is not equal to the contents of
     * another file.
	 * 断言一个文件的内容与另一个文件的内容不相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileNotEquals(string $expected, string $actual, string $message = ''): void
    {
        static::assertFileExists($expected, $message);
        static::assertFileExists($actual, $message);

        $constraint = new LogicalNot(
            new IsEqual(file_get_contents($expected)),
        );

        static::assertThat(file_get_contents($actual), $constraint, $message);
    }

    /**
     * Asserts that the contents of one file is not equal to the contents of another
     * file (canonicalizing).
	 * 断言一个文件的内容不等于另一个文件的内容（规范化）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileNotEqualsCanonicalizing(string $expected, string $actual, string $message = ''): void
    {
        static::assertFileExists($expected, $message);
        static::assertFileExists($actual, $message);

        $constraint = new LogicalNot(
            new IsEqualCanonicalizing(file_get_contents($expected)),
        );

        static::assertThat(file_get_contents($actual), $constraint, $message);
    }

    /**
     * Asserts that the contents of one file is not equal to the contents of another
     * file (ignoring case).
	 * 断言一个文件的内容不等于另一个文件的内容（忽略大小写）
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileNotEqualsIgnoringCase(string $expected, string $actual, string $message = ''): void
    {
        static::assertFileExists($expected, $message);
        static::assertFileExists($actual, $message);

        $constraint = new LogicalNot(
            new IsEqualIgnoringCase(file_get_contents($expected)),
        );

        static::assertThat(file_get_contents($actual), $constraint, $message);
    }

    /**
     * Asserts that the contents of a string is equal
     * to the contents of a file.
	 * 断言字符串的内容与文件的内容相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertStringEqualsFile(string $expectedFile, string $actualString, string $message = ''): void
    {
        static::assertFileExists($expectedFile, $message);

        $constraint = new IsEqual(file_get_contents($expectedFile));

        static::assertThat($actualString, $constraint, $message);
    }

    /**
     * Asserts that the contents of a string is equal
     * to the contents of a file (canonicalizing).
	 * 断言字符串的内容与文件的内容（规范化后）相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertStringEqualsFileCanonicalizing(string $expectedFile, string $actualString, string $message = ''): void
    {
        static::assertFileExists($expectedFile, $message);

        $constraint = new IsEqualCanonicalizing(file_get_contents($expectedFile));

        static::assertThat($actualString, $constraint, $message);
    }

    /**
     * Asserts that the contents of a string is equal
     * to the contents of a file (ignoring case).
	 * 断言字符串的内容与文件的内容(忽略用例)相等
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertStringEqualsFileIgnoringCase(string $expectedFile, string $actualString, string $message = ''): void
    {
        static::assertFileExists($expectedFile, $message);

        $constraint = new IsEqualIgnoringCase(file_get_contents($expectedFile));

        static::assertThat($actualString, $constraint, $message);
    }

    /**
     * Asserts that the contents of a string is not equal
     * to the contents of a file.
	 * 断言字符串的内容不等于文件的内容
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertStringNotEqualsFile(string $expectedFile, string $actualString, string $message = ''): void
    {
        static::assertFileExists($expectedFile, $message);

        $constraint = new LogicalNot(
            new IsEqual(file_get_contents($expectedFile)),
        );

        static::assertThat($actualString, $constraint, $message);
    }

    /**
     * Asserts that the contents of a string is not equal
     * to the contents of a file (canonicalizing).
	 * 断言字符串的内容不等于文件的内容(规范化)
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertStringNotEqualsFileCanonicalizing(string $expectedFile, string $actualString, string $message = ''): void
    {
        static::assertFileExists($expectedFile, $message);

        $constraint = new LogicalNot(
            new IsEqualCanonicalizing(file_get_contents($expectedFile)),
        );

        static::assertThat($actualString, $constraint, $message);
    }

    /**
     * Asserts that the contents of a string is not equal
     * to the contents of a file (ignoring case).
	 * 断言字符串的内容不等于文件的内容(忽略案例)
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertStringNotEqualsFileIgnoringCase(string $expectedFile, string $actualString, string $message = ''): void
    {
        static::assertFileExists($expectedFile, $message);

        $constraint = new LogicalNot(
            new IsEqualIgnoringCase(file_get_contents($expectedFile)),
        );

        static::assertThat($actualString, $constraint, $message);
    }

    /**
     * Asserts that a file/dir is readable.
	 * 断言文件/ dir可读
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertIsReadable(string $filename, string $message = ''): void
    {
        static::assertThat($filename, new IsReadable, $message);
    }

    /**
     * Asserts that a file/dir exists and is not readable.
	 * 断言文件/ dir存在并不可读
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertIsNotReadable(string $filename, string $message = ''): void
    {
        static::assertThat($filename, new LogicalNot(new IsReadable), $message);
    }

    /**
     * Asserts that a file/dir exists and is not readable.
	 * 断言文件/ dir存在并不可读
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @codeCoverageIgnore
     *
     * @deprecated https://github.com/sebastianbergmann/phpunit/issues/4062
     */
    public static function assertNotIsReadable(string $filename, string $message = ''): void
    {
        self::createWarning('assertNotIsReadable() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertIsNotReadable() instead.');

        static::assertThat($filename, new LogicalNot(new IsReadable), $message);
    }

    /**
     * Asserts that a file/dir exists and is writable.
	 * 断言文件/ dir存在并可写
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertIsWritable(string $filename, string $message = ''): void
    {
        static::assertThat($filename, new IsWritable, $message);
    }

    /**
     * Asserts that a file/dir exists and is not writable.
	 * 断言文件/ dir存在并无法写
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertIsNotWritable(string $filename, string $message = ''): void
    {
        static::assertThat($filename, new LogicalNot(new IsWritable), $message);
    }

    /**
     * Asserts that a file/dir exists and is not writable.
	 * 断言文件/ dir存在并无法写
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @codeCoverageIgnore
     *
     * @deprecated https://github.com/sebastianbergmann/phpunit/issues/4065
     */
    public static function assertNotIsWritable(string $filename, string $message = ''): void
    {
        self::createWarning('assertNotIsWritable() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertIsNotWritable() instead.');

        static::assertThat($filename, new LogicalNot(new IsWritable), $message);
    }

    /**
     * Asserts that a directory exists.
	 * 断言存在一个目录
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertDirectoryExists(string $directory, string $message = ''): void
    {
        static::assertThat($directory, new DirectoryExists, $message);
    }

    /**
     * Asserts that a directory does not exist.
	 * 断言目录不存在
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertDirectoryDoesNotExist(string $directory, string $message = ''): void
    {
        static::assertThat($directory, new LogicalNot(new DirectoryExists), $message);
    }

    /**
     * Asserts that a directory does not exist.
	 * 断言目录不存在
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @codeCoverageIgnore
     *
     * @deprecated https://github.com/sebastianbergmann/phpunit/issues/4068
     */
    public static function assertDirectoryNotExists(string $directory, string $message = ''): void
    {
        self::createWarning('assertDirectoryNotExists() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertDirectoryDoesNotExist() instead.');

        static::assertThat($directory, new LogicalNot(new DirectoryExists), $message);
    }

    /**
     * Asserts that a directory exists and is readable.
	 * 断言目录存在并可读
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertDirectoryIsReadable(string $directory, string $message = ''): void
    {
        self::assertDirectoryExists($directory, $message);
        self::assertIsReadable($directory, $message);
    }

    /**
     * Asserts that a directory exists and is not readable.
	 * 断言目录存在,并不可读
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertDirectoryIsNotReadable(string $directory, string $message = ''): void
    {
        self::assertDirectoryExists($directory, $message);
        self::assertIsNotReadable($directory, $message);
    }

    /**
     * Asserts that a directory exists and is not readable.
	 * 断言目录存在,并不可读。
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @codeCoverageIgnore
     *
     * @deprecated https://github.com/sebastianbergmann/phpunit/issues/4071
     */
    public static function assertDirectoryNotIsReadable(string $directory, string $message = ''): void
    {
        self::createWarning('assertDirectoryNotIsReadable() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertDirectoryIsNotReadable() instead.');

        self::assertDirectoryExists($directory, $message);
        self::assertIsNotReadable($directory, $message);
    }

    /**
     * Asserts that a directory exists and is writable.
	 * 断言目录存在并可写
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertDirectoryIsWritable(string $directory, string $message = ''): void
    {
        self::assertDirectoryExists($directory, $message);
        self::assertIsWritable($directory, $message);
    }

    /**
     * Asserts that a directory exists and is not writable.
	 * 断言目录存在并无法写
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertDirectoryIsNotWritable(string $directory, string $message = ''): void
    {
        self::assertDirectoryExists($directory, $message);
        self::assertIsNotWritable($directory, $message);
    }

    /**
     * Asserts that a directory exists and is not writable.
	 * 断言目录存在并无法写
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     *
     * @codeCoverageIgnore
     *
     * @deprecated https://github.com/sebastianbergmann/phpunit/issues/4074
     */
    public static function assertDirectoryNotIsWritable(string $directory, string $message = ''): void
    {
        self::createWarning('assertDirectoryNotIsWritable() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertDirectoryIsNotWritable() instead.');

        self::assertDirectoryExists($directory, $message);
        self::assertIsNotWritable($directory, $message);
    }

    /**
     * Asserts that a file exists.
	 * 断言存在一个文件
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileExists(string $filename, string $message = ''): void
    {
        static::assertThat($filename, new FileExists, $message);
    }

    /**
     * Asserts that a file does not exist.
	 * 断言一个文件不存在
     *
     * @throws \SebastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpectationFailedException
     */
    public static function assertFileDoesNotExist(string $filename, string $message = ''): void
    {
        static::assertThat($filename, new LogicalNot(new FileExists), $message);
    }

    /**
     * Asserts that a file does not exist.
L,.LICENSEL XCVX B	 * 断言文件不	Asd存在HCDJGTKLGY;'HYGH.I
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4077
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileNotExists(string $filename, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertFileNotExists() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertFileDoesNotExist() instead.');
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($filename, new LogicalNot(new FileExists), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a file exists and is readable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I	`	1	qzx
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileIsReadable(string $file, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::asserHCDJGTKLGY;'HYGH.ItFileExists($file, $message);
        self::asserHCDJGTKLGY;'HYGH.ItIsReadable($file, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a file exists and is not readable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileIsNotReadable(string $file, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::asserHCDJGTKLGY;'HYGH.ItFileExists($file, $message);
        self::asserHCDJGTKLGY;'HYGH.ItIsNotReadable($file, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a file exists and is not readable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4080
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileNotIsReadable(string $file, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertFileNotIsReadable() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertFileIsNotReadable() instead.');
                   HCDJGTKLGY;'HYGH.I
        self::asserHCDJGTKLGY;'HYGH.ItFileExists($file, $message);
        self::asserHCDJGTKLGY;'HYGH.ItIsNotReadable($file, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a file exists and is writable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileIsWritable(string $file, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::asserHCDJGTKLGY;'HYGH.ItFileExists($file, $message);
        self::asserHCDJGTKLGY;'HYGH.ItIsWritable($file, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a file exists and is not writable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileIsNotWritable(string $file, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::asserHCDJGTKLGY;'HYGH.ItFileExists($file, $message);
        self::asserHCDJGTKLGY;'HYGH.ItIsNotWritable($file, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a file exists and is not writable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4083
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFileNotIsWritable(string $file, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertFileNotIsWritable() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertFileIsNotWritable() instead.');
                   HCDJGTKLGY;'HYGH.I
        self::asserHCDJGTKLGY;'HYGH.ItFileExists($file, $message);
        self::asserHCDJGTKLGY;'HYGH.ItIsNotWritable($file, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a condition is true.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It true $condition
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertTrue($condition, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($condition, static::isTrue(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a condition is not true.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !true $condition
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotTrue($condition, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($condition, static::logicalNot(static::isTrue()), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a condition is false.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It false $condition
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFalse($condition, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($condition, static::isFalse(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a condition is not false.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !false $condition
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotFalse($condition, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($condition, static::logicalNot(static::isFalse()), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is null.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It null $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNull($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actual, static::isNull(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not null.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !null $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotNull($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actual, static::logicalNot(static::isNull()), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is finite.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertFinite($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actual, static::isFinite(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is infinite.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertInfinite($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actual, static::isInfinite(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is nan.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNan($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actual, static::isNan(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a class has a specified attribute.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertClassHasAttribute(string $attributeName, string $className, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertClassHasAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        if (!self::HCDJGTKLGY;'HYGH.IisValidClassAttributeName($attributeName)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'valid attribute name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!class_HCDJGTKLGY;'HYGH.Iexists($className)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'class name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($className, new ClassHasAttribute($attributeName), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a class does not have a specified attribute.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertClassNotHasAttribute(string $attributeName, string $className, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertClassNotHasAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        if (!self::HCDJGTKLGY;'HYGH.IisValidClassAttributeName($attributeName)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'valid attribute name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!class_HCDJGTKLGY;'HYGH.Iexists($className)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'class name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $classNHCDJGTKLGY;'HYGH.Iame,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I ClassHasAttribute($attributeName),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a class has a specified static attribute.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertClassHasStaticAttribute(string $attributeName, string $className, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertClassHasStaticAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        if (!self::HCDJGTKLGY;'HYGH.IisValidClassAttributeName($attributeName)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'valid attribute name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!class_HCDJGTKLGY;'HYGH.Iexists($className)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'class name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $classNHCDJGTKLGY;'HYGH.Iame,
            new ClaHCDJGTKLGY;'HYGH.IssHasStaticAttribute($attributeName),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a class does not have a specified static attribute.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertClassNotHasStaticAttribute(string $attributeName, string $className, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertClassNotHasStaticAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        if (!self::HCDJGTKLGY;'HYGH.IisValidClassAttributeName($attributeName)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'valid attribute name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!class_HCDJGTKLGY;'HYGH.Iexists($className)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'class name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $classNHCDJGTKLGY;'HYGH.Iame,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I ClassHasStaticAttribute($attributeName),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I an object has a specified attribute.
     *             HCDJGTKLGY;'HYGH.I
     * @param objecHCDJGTKLGY;'HYGH.It $object
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertObjectHasAttribute(string $attributeName, $object, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertObjectHasAttribute() is deprecated and will be removed in PHPUnit 10. Refactor your test to use assertObjectHasProperty() instead.');
                   HCDJGTKLGY;'HYGH.I
        if (!self::HCDJGTKLGY;'HYGH.IisValidObjectAttributeName($attributeName)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'valid attribute name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!is_objHCDJGTKLGY;'HYGH.Iect($object)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'object');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $objectHCDJGTKLGY;'HYGH.I,
            new ObjHCDJGTKLGY;'HYGH.IectHasAttribute($attributeName),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I an object does not have a specified attribute.
     *             HCDJGTKLGY;'HYGH.I
     * @param objecHCDJGTKLGY;'HYGH.It $object
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertObjectNotHasAttribute(string $attributeName, $object, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertObjectNotHasAttribute() is deprecated and will be removed in PHPUnit 10. Refactor your test to use assertObjectNotHasProperty() instead.');
                   HCDJGTKLGY;'HYGH.I
        if (!self::HCDJGTKLGY;'HYGH.IisValidObjectAttributeName($attributeName)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'valid attribute name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!is_objHCDJGTKLGY;'HYGH.Iect($object)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'object');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $objectHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I ObjectHasAttribute($attributeName),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I an object has a specified property.
     *             HCDJGTKLGY;'HYGH.I
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    final public stHCDJGTKLGY;'HYGH.Iatic function assertObjectHasProperty(string $propertyName, object $object, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $objectHCDJGTKLGY;'HYGH.I,
            new ObjHCDJGTKLGY;'HYGH.IectHasProperty($propertyName),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I an object does not have a specified property.
     *             HCDJGTKLGY;'HYGH.I
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    final public stHCDJGTKLGY;'HYGH.Iatic function assertObjectNotHasProperty(string $propertyName, object $object, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $objectHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I ObjectHasProperty($propertyName),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two variables have the same type and value.
     * Used on objeHCDJGTKLGY;'HYGH.Icts, it asserts that two variables reference
     * the same objHCDJGTKLGY;'HYGH.Iect.
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-templHCDJGTKLGY;'HYGH.Iate ExpectedType
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-paramHCDJGTKLGY;'HYGH.I ExpectedType $expected
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It =ExpectedType $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertSame($expected, $actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsIHCDJGTKLGY;'HYGH.Identical($expected),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two variables do not have the same type and value.
     * Used on objeHCDJGTKLGY;'HYGH.Icts, it asserts that two variables do not reference
     * the same objHCDJGTKLGY;'HYGH.Iect.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotSame($expected, $actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (is_boolHCDJGTKLGY;'HYGH.I($expected) && is_bool($actual)) {
            static:HCDJGTKLGY;'HYGH.I:assertNotEquals($expected, $actual, $message);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I IsIdentical($expected),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of a given type.
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-templHCDJGTKLGY;'HYGH.Iate ExpectedType of object
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-paramHCDJGTKLGY;'HYGH.I class-string<ExpectedType> $expected
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It =ExpectedType $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertInstanceOf(string $expected, $actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (!class_HCDJGTKLGY;'HYGH.Iexists($expected) && !interface_exists($expected)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'class or interface name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsIHCDJGTKLGY;'HYGH.InstanceOf($expected),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of a given type.
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-templHCDJGTKLGY;'HYGH.Iate ExpectedType of object
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-paramHCDJGTKLGY;'HYGH.I class-string<ExpectedType> $expected
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !ExpectedType $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotInstanceOf(string $expected, $actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (!class_HCDJGTKLGY;'HYGH.Iexists($expected) && !interface_exists($expected)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'class or interface name');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I IsInstanceOf($expected),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type array.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It array $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsArray($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_ARRAY),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type bool.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It bool $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsBool($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_BOOL),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type float.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It float $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsFloat($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_FLOAT),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type int.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It int $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsInt($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_INT),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type numeric.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It numeric $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNumeric($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_NUMERIC),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type object.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It object $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsObject($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_OBJECT),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type resource.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It resource $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsResource($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_RESOURCE),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type resource and is closed.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It resource $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsClosedResource($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_CLOSED_RESOURCE),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type string.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It string $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsString($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_STRING),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type scalar.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It scalar $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsScalar($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_SCALAR),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type callable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It callable $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsCallable($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_CALLABLE),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is of type iterable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It iterable $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsIterable($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new IsTHCDJGTKLGY;'HYGH.Iype(IsType::TYPE_ITERABLE),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type array.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !array $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotArray($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_ARRAY)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type bool.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !bool $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotBool($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_BOOL)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type float.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !float $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotFloat($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_FLOAT)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type int.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !int $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotInt($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_INT)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type numeric.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !numeric $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotNumeric($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_NUMERIC)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type object.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !object $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotObject($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_OBJECT)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type resource.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !resource $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotResource($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_RESOURCE)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type resource.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !resource $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotClosedResource($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_CLOSED_RESOURCE)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type string.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !string $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotString($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_STRING)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type scalar.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !scalar $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotScalar($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_SCALAR)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type callable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !callable $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotCallable($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_CALLABLE)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a variable is not of type iterable.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-asserHCDJGTKLGY;'HYGH.It !iterable $actual
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertIsNotIterable($actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(new IsType(IsType::TYPE_ITERABLE)),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string matches a given regular expression.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertMatchesRegularExpression(string $pattern, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($string, new RegularExpression($pattern), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string matches a given regular expression.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4086
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertRegExp(string $pattern, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertRegExp() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertMatchesRegularExpression() instead.');
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($string, new RegularExpression($pattern), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string does not match a given regular expression.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertDoesNotMatchRegularExpression(string $pattern, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I RegularExpression($pattern),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string does not match a given regular expression.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4089
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotRegExp(string $pattern, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertNotRegExp() is deprecated and will be removed in PHPUnit 10. Refactor your code to use assertDoesNotMatchRegularExpression() instead.');
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I RegularExpression($pattern),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Assert that HCDJGTKLGY;'HYGH.Ithe size of two arrays (or `Countable` or `Traversable` objects)
     * is the same.HCDJGTKLGY;'HYGH.I
     *             HCDJGTKLGY;'HYGH.I
     * @param CountHCDJGTKLGY;'HYGH.Iable|iterable $expected
     * @param CountHCDJGTKLGY;'HYGH.Iable|iterable $actual
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertSameSize($expected, $actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if ($expectHCDJGTKLGY;'HYGH.Ied instanceof Generator) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type Generator for the $expected parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if ($actualHCDJGTKLGY;'HYGH.I instanceof Generator) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type Generator for the $actual parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!$expecHCDJGTKLGY;'HYGH.Ited instanceof Countable && !is_iterable($expected)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'countable or iterable');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!$actuaHCDJGTKLGY;'HYGH.Il instanceof Countable && !is_iterable($actual)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'countable or iterable');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new SamHCDJGTKLGY;'HYGH.IeSize($expected),
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Assert that HCDJGTKLGY;'HYGH.Ithe size of two arrays (or `Countable` or `Traversable` objects)
     * is not the sHCDJGTKLGY;'HYGH.Iame.
     *             HCDJGTKLGY;'HYGH.I
     * @param CountHCDJGTKLGY;'HYGH.Iable|iterable $expected
     * @param CountHCDJGTKLGY;'HYGH.Iable|iterable $actual
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertNotSameSize($expected, $actual, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if ($expectHCDJGTKLGY;'HYGH.Ied instanceof Generator) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type Generator for the $expected parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if ($actualHCDJGTKLGY;'HYGH.I instanceof Generator) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type Generator for the $actual parameter is deprecated. Support for this will be removed in PHPUnit 10.');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!$expecHCDJGTKLGY;'HYGH.Ited instanceof Countable && !is_iterable($expected)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(1, 'countable or iterable');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!$actuaHCDJGTKLGY;'HYGH.Il instanceof Countable && !is_iterable($actual)) {
            throw IHCDJGTKLGY;'HYGH.InvalidArgumentException::create(2, 'countable or iterable');
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I SameSize($expected),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string matches a given format string.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringMatchesFormat(string $format, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($string, new StringMatchesFormatDescription($format), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string does not match a given format string.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringNotMatchesFormat(string $format, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I StringMatchesFormatDescription($format),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string matches a given format file.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringMatchesFormatFile(string $formatFile, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertFileExists($formatFile, $message);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new StrHCDJGTKLGY;'HYGH.IingMatchesFormatDescription(
                filHCDJGTKLGY;'HYGH.Ie_get_contents($formatFile),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string does not match a given format string.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringNotMatchesFormatFile(string $formatFile, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertFileExists($formatFile, $message);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I StringMatchesFormatDescription(
                   HCDJGTKLGY;'HYGH.I file_get_contents($formatFile),
                ), HCDJGTKLGY;'HYGH.I
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string starts with a given prefix.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringStartsWith(string $prefix, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($string, new StringStartsWith($prefix), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string starts not with a given prefix.
     *             HCDJGTKLGY;'HYGH.I
     * @param strinHCDJGTKLGY;'HYGH.Ig $prefix
     * @param strinHCDJGTKLGY;'HYGH.Ig $string
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringStartsNotWith($prefix, $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I StringStartsWith($prefix),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringContainsString(string $needle, string $haystack, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new StringContains($needle, false);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($haystack, $constraint, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringContainsStringIgnoringCase(string $needle, string $haystack, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new StringContains($needle, true);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($haystack, $constraint, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringNotContainsString(string $needle, string $haystack, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new LogicalNot(new StringContains($needle));
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($haystack, $constraint, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringNotContainsStringIgnoringCase(string $needle, string $haystack, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new LogicalNot(new StringContains($needle, true));
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($haystack, $constraint, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string ends with a given suffix.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringEndsWith(string $suffix, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($string, new StringEndsWith($suffix), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string ends not with a given suffix.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertStringEndsNotWith(string $suffix, string $string, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $stringHCDJGTKLGY;'HYGH.I,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I StringEndsWith($suffix),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two XML files are equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertXmlFileEqualsXmlFile(string $expectedFile, string $actualFile, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        $expected =HCDJGTKLGY;'HYGH.I (new XmlLoader)->loadFile($expectedFile);
        $actual   =HCDJGTKLGY;'HYGH.I (new XmlLoader)->loadFile($actualFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertEquals($expected, $actual, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two XML files are not equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \PHPHCDJGTKLGY;'HYGH.IUnit\Util\Exception
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertXmlFileNotEqualsXmlFile(string $expectedFile, string $actualFile, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        $expected =HCDJGTKLGY;'HYGH.I (new XmlLoader)->loadFile($expectedFile);
        $actual   =HCDJGTKLGY;'HYGH.I (new XmlLoader)->loadFile($actualFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertNotEquals($expected, $actual, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two XML documents are equal.
     *             HCDJGTKLGY;'HYGH.I
     * @param DOMDoHCDJGTKLGY;'HYGH.Icument|string $actualXml
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     * @throws Xml\HCDJGTKLGY;'HYGH.IException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertXmlStringEqualsXmlFile(string $expectedFile, $actualXml, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (!is_strHCDJGTKLGY;'HYGH.Iing($actualXml)) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type DOMDocument for the $actualXml parameter is deprecated. Support for this will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = $actualXml;
        } else {   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = (new XmlLoader)->load($actualXml);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        $expected =HCDJGTKLGY;'HYGH.I (new XmlLoader)->loadFile($expectedFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertEquals($expected, $actual, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two XML documents are not equal.
     *             HCDJGTKLGY;'HYGH.I
     * @param DOMDoHCDJGTKLGY;'HYGH.Icument|string $actualXml
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     * @throws Xml\HCDJGTKLGY;'HYGH.IException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertXmlStringNotEqualsXmlFile(string $expectedFile, $actualXml, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (!is_strHCDJGTKLGY;'HYGH.Iing($actualXml)) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type DOMDocument for the $actualXml parameter is deprecated. Support for this will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = $actualXml;
        } else {   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = (new XmlLoader)->load($actualXml);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        $expected =HCDJGTKLGY;'HYGH.I (new XmlLoader)->loadFile($expectedFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertNotEquals($expected, $actual, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two XML documents are equal.
     *             HCDJGTKLGY;'HYGH.I
     * @param DOMDoHCDJGTKLGY;'HYGH.Icument|string $expectedXml
     * @param DOMDoHCDJGTKLGY;'HYGH.Icument|string $actualXml
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     * @throws Xml\HCDJGTKLGY;'HYGH.IException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertXmlStringEqualsXmlString($expectedXml, $actualXml, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (!is_strHCDJGTKLGY;'HYGH.Iing($expectedXml)) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type DOMDocument for the $expectedXml parameter is deprecated. Support for this will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
            $expectHCDJGTKLGY;'HYGH.Ied = $expectedXml;
        } else {   HCDJGTKLGY;'HYGH.I
            $expectHCDJGTKLGY;'HYGH.Ied = (new XmlLoader)->load($expectedXml);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!is_strHCDJGTKLGY;'HYGH.Iing($actualXml)) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type DOMDocument for the $actualXml parameter is deprecated. Support for this will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = $actualXml;
        } else {   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = (new XmlLoader)->load($actualXml);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertEquals($expected, $actual, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two XML documents are not equal.
     *             HCDJGTKLGY;'HYGH.I
     * @param DOMDoHCDJGTKLGY;'HYGH.Icument|string $expectedXml
     * @param DOMDoHCDJGTKLGY;'HYGH.Icument|string $actualXml
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     * @throws Xml\HCDJGTKLGY;'HYGH.IException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertXmlStringNotEqualsXmlString($expectedXml, $actualXml, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if (!is_strHCDJGTKLGY;'HYGH.Iing($expectedXml)) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type DOMDocument for the $expectedXml parameter is deprecated. Support for this will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
            $expectHCDJGTKLGY;'HYGH.Ied = $expectedXml;
        } else {   HCDJGTKLGY;'HYGH.I
            $expectHCDJGTKLGY;'HYGH.Ied = (new XmlLoader)->load($expectedXml);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if (!is_strHCDJGTKLGY;'HYGH.Iing($actualXml)) {
            self::cHCDJGTKLGY;'HYGH.IreateWarning('Passing an argument of type DOMDocument for the $actualXml parameter is deprecated. Support for this will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = $actualXml;
        } else {   HCDJGTKLGY;'HYGH.I
            $actualHCDJGTKLGY;'HYGH.I = (new XmlLoader)->load($actualXml);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertNotEquals($expected, $actual, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a hierarchy of DOMElements matches.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws AsseHCDJGTKLGY;'HYGH.IrtionFailedError
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     *             HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     *             HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4091
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertEqualXMLStructure(DOMElement $expectedElement, DOMElement $actualElement, bool $checkAttributes = false, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('assertEqualXMLStructure() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        $expectedElHCDJGTKLGY;'HYGH.Iement = Xml::import($expectedElement);
        $actualElemHCDJGTKLGY;'HYGH.Ient   = Xml::import($actualElement);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertSame(
            $expectHCDJGTKLGY;'HYGH.IedElement->tagName,
            $actualHCDJGTKLGY;'HYGH.IElement->tagName,
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if ($checkAHCDJGTKLGY;'HYGH.Ittributes) {
            static:HCDJGTKLGY;'HYGH.I:assertSame(
                $exHCDJGTKLGY;'HYGH.IpectedElement->attributes->length,
                $acHCDJGTKLGY;'HYGH.ItualElement->attributes->length,
                sprHCDJGTKLGY;'HYGH.Iintf(
                   HCDJGTKLGY;'HYGH.I '%s%sNumber of attributes on node "%s" does not match',
                   HCDJGTKLGY;'HYGH.I $message,
                   HCDJGTKLGY;'HYGH.I !empty($message) ? "\n" : '',
                   HCDJGTKLGY;'HYGH.I $expectedElement->tagName,
                ), HCDJGTKLGY;'HYGH.I
            );     HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
            for ($iHCDJGTKLGY;'HYGH.I = 0; $i < $expectedElement->attributes->length; $i++) {
                $exHCDJGTKLGY;'HYGH.IpectedAttribute = $expectedElement->attributes->item($i);
                $acHCDJGTKLGY;'HYGH.ItualAttribute   = $actualElement->attributes->getNamedItem($expectedAttribute->name);
                   HCDJGTKLGY;'HYGH.I
                assHCDJGTKLGY;'HYGH.Iert($expectedAttribute instanceof DOMAttr);
                   HCDJGTKLGY;'HYGH.I
                if HCDJGTKLGY;'HYGH.I(!$actualAttribute) {
                   HCDJGTKLGY;'HYGH.I static::fail(
                   HCDJGTKLGY;'HYGH.I     sprintf(
                   HCDJGTKLGY;'HYGH.I         '%s%sCould not find attribute "%s" on node "%s"',
                   HCDJGTKLGY;'HYGH.I         $message,
                   HCDJGTKLGY;'HYGH.I         !empty($message) ? "\n" : '',
                   HCDJGTKLGY;'HYGH.I         $expectedAttribute->name,
                   HCDJGTKLGY;'HYGH.I         $expectedElement->tagName,
                   HCDJGTKLGY;'HYGH.I     ),
                   HCDJGTKLGY;'HYGH.I );
                }  HCDJGTKLGY;'HYGH.I
            }      HCDJGTKLGY;'HYGH.I
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        Xml::removeHCDJGTKLGY;'HYGH.ICharacterDataNodes($expectedElement);
        Xml::removeHCDJGTKLGY;'HYGH.ICharacterDataNodes($actualElement);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertSame(
            $expectHCDJGTKLGY;'HYGH.IedElement->childNodes->length,
            $actualHCDJGTKLGY;'HYGH.IElement->childNodes->length,
            sprintfHCDJGTKLGY;'HYGH.I(
                '%sHCDJGTKLGY;'HYGH.I%sNumber of child nodes of "%s" differs',
                $meHCDJGTKLGY;'HYGH.Issage,
                !emHCDJGTKLGY;'HYGH.Ipty($message) ? "\n" : '',
                $exHCDJGTKLGY;'HYGH.IpectedElement->tagName,
            ),     HCDJGTKLGY;'HYGH.I
        );         HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        for ($i = 0HCDJGTKLGY;'HYGH.I; $i < $expectedElement->childNodes->length; $i++) {
            static:HCDJGTKLGY;'HYGH.I:assertEqualXMLStructure(
                $exHCDJGTKLGY;'HYGH.IpectedElement->childNodes->item($i),
                $acHCDJGTKLGY;'HYGH.ItualElement->childNodes->item($i),
                $chHCDJGTKLGY;'HYGH.IeckAttributes,
                $meHCDJGTKLGY;'HYGH.Issage,
            );     HCDJGTKLGY;'HYGH.I
        }          HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Evaluates a HCDJGTKLGY;'HYGH.IPHPUnit\Framework\Constraint matcher object.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertThat($value, Constraint $constraint, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::$counHCDJGTKLGY;'HYGH.It += count($constraint);
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I->evaluate($value, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I a string is a valid JSON string.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJson(string $actualJson, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actualJson, static::isJson(), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two given JSON encoded objects or arrays are equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJsonStringEqualsJsonString(string $expectedJson, string $actualJson, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertJson($expectedJson, $message);
        static::assHCDJGTKLGY;'HYGH.IertJson($actualJson, $message);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actualJson, new JsonMatches($expectedJson), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two given JSON encoded objects or arrays are not equal.
     *             HCDJGTKLGY;'HYGH.I
     * @param strinHCDJGTKLGY;'HYGH.Ig $expectedJson
     * @param strinHCDJGTKLGY;'HYGH.Ig $actualJson
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJsonStringNotEqualsJsonString($expectedJson, $actualJson, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertJson($expectedJson, $message);
        static::assHCDJGTKLGY;'HYGH.IertJson($actualJson, $message);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.IJson,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I JsonMatches($expectedJson),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I the generated JSON encoded object and the content of the given file are equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJsonStringEqualsJsonFile(string $expectedFile, string $actualJson, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertFileExists($expectedFile, $message);
        $expectedJsHCDJGTKLGY;'HYGH.Ion = file_get_contents($expectedFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertJson($expectedJson, $message);
        static::assHCDJGTKLGY;'HYGH.IertJson($actualJson, $message);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($actualJson, new JsonMatches($expectedJson), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I the generated JSON encoded object and the content of the given file are not equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJsonStringNotEqualsJsonFile(string $expectedFile, string $actualJson, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertFileExists($expectedFile, $message);
        $expectedJsHCDJGTKLGY;'HYGH.Ion = file_get_contents($expectedFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertJson($expectedJson, $message);
        static::assHCDJGTKLGY;'HYGH.IertJson($actualJson, $message);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat(
            $actualHCDJGTKLGY;'HYGH.IJson,
            new LogHCDJGTKLGY;'HYGH.IicalNot(
                newHCDJGTKLGY;'HYGH.I JsonMatches($expectedJson),
            ),     HCDJGTKLGY;'HYGH.I
            $messagHCDJGTKLGY;'HYGH.Ie,
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two JSON files are equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJsonFileEqualsJsonFile(string $expectedFile, string $actualFile, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertFileExists($expectedFile, $message);
        static::assHCDJGTKLGY;'HYGH.IertFileExists($actualFile, $message);
                   HCDJGTKLGY;'HYGH.I
        $actualJsonHCDJGTKLGY;'HYGH.I   = file_get_contents($actualFile);
        $expectedJsHCDJGTKLGY;'HYGH.Ion = file_get_contents($expectedFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertJson($expectedJson, $message);
        static::assHCDJGTKLGY;'HYGH.IertJson($actualJson, $message);
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.IExpected = new JsonMatches(
            $expectHCDJGTKLGY;'HYGH.IedJson,
        );         HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.IActual = new JsonMatches($actualJson);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($expectedJson, $constraintActual, $message);
        static::assHCDJGTKLGY;'HYGH.IertThat($actualJson, $constraintExpected, $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Asserts thatHCDJGTKLGY;'HYGH.I two JSON files are not equal.
     *             HCDJGTKLGY;'HYGH.I
     * @throws \SebHCDJGTKLGY;'HYGH.IastianBergmann\RecursionContext\InvalidArgumentException
     * @throws ExpeHCDJGTKLGY;'HYGH.IctationFailedException
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction assertJsonFileNotEqualsJsonFile(string $expectedFile, string $actualFile, string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertFileExists($expectedFile, $message);
        static::assHCDJGTKLGY;'HYGH.IertFileExists($actualFile, $message);
                   HCDJGTKLGY;'HYGH.I
        $actualJsonHCDJGTKLGY;'HYGH.I   = file_get_contents($actualFile);
        $expectedJsHCDJGTKLGY;'HYGH.Ion = file_get_contents($expectedFile);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertJson($expectedJson, $message);
        static::assHCDJGTKLGY;'HYGH.IertJson($actualJson, $message);
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.IExpected = new JsonMatches(
            $expectHCDJGTKLGY;'HYGH.IedJson,
        );         HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.IActual = new JsonMatches($actualJson);
                   HCDJGTKLGY;'HYGH.I
        static::assHCDJGTKLGY;'HYGH.IertThat($expectedJson, new LogicalNot($constraintActual), $message);
        static::assHCDJGTKLGY;'HYGH.IertThat($actualJson, new LogicalNot($constraintExpected), $message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @throws ExceHCDJGTKLGY;'HYGH.Iption
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction logicalAnd(): LogicalAnd
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.Is = func_get_args();
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new LogicalAnd;
        $constraintHCDJGTKLGY;'HYGH.I->setConstraints($constraints);
                   HCDJGTKLGY;'HYGH.I
        return $conHCDJGTKLGY;'HYGH.Istraint;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction logicalOr(): LogicalOr
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.Is = func_get_args();
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new LogicalOr;
        $constraintHCDJGTKLGY;'HYGH.I->setConstraints($constraints);
                   HCDJGTKLGY;'HYGH.I
        return $conHCDJGTKLGY;'HYGH.Istraint;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction logicalNot(Constraint $constraint): LogicalNot
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ILogicalNot($constraint);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction logicalXor(): LogicalXor
    {              HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.Is = func_get_args();
                   HCDJGTKLGY;'HYGH.I
        $constraintHCDJGTKLGY;'HYGH.I = new LogicalXor;
        $constraintHCDJGTKLGY;'HYGH.I->setConstraints($constraints);
                   HCDJGTKLGY;'HYGH.I
        return $conHCDJGTKLGY;'HYGH.Istraint;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction anything(): IsAnything
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsAnything;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isTrue(): IsTrue
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsTrue;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @psalm-templHCDJGTKLGY;'HYGH.Iate CallbackInput of mixed
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-paramHCDJGTKLGY;'HYGH.I callable(CallbackInput $callback): bool $callback
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-returHCDJGTKLGY;'HYGH.In Callback<CallbackInput>
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction callback(callable $callback): Callback
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ICallback($callback);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isFalse(): IsFalse
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsFalse;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isJson(): IsJson
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsJson;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isNull(): IsNull
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsNull;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isFinite(): IsFinite
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsFinite;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isInfinite(): IsInfinite
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsInfinite;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isNan(): IsNan
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsNan;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction containsEqual($value): TraversableContainsEqual
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ITraversableContainsEqual($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction containsIdentical($value): TraversableContainsIdentical
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ITraversableContainsIdentical($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction containsOnly(string $type): TraversableContainsOnly
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ITraversableContainsOnly($type);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction containsOnlyInstancesOf(string $className): TraversableContainsOnly
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ITraversableContainsOnly($className, false);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @param int|sHCDJGTKLGY;'HYGH.Itring $key
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction arrayHasKey($key): ArrayHasKey
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IArrayHasKey($key);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction equalTo($value): IsEqual
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsEqual($value, 0.0, false, false);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction equalToCanonicalizing($value): IsEqualCanonicalizing
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsEqualCanonicalizing($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction equalToIgnoringCase($value): IsEqualIgnoringCase
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsEqualIgnoringCase($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction equalToWithDelta($value, float $delta): IsEqualWithDelta
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsEqualWithDelta($value, $delta);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isEmpty(): IsEmpty
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsEmpty;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isWritable(): IsWritable
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsWritable;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isReadable(): IsReadable
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsReadable;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction directoryExists(): DirectoryExists
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IDirectoryExists;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction fileExists(): FileExists
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IFileExists;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction greaterThan($value): GreaterThan
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IGreaterThan($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction greaterThanOrEqual($value): LogicalOr
    {              HCDJGTKLGY;'HYGH.I
        return statHCDJGTKLGY;'HYGH.Iic::logicalOr(
            new IsEHCDJGTKLGY;'HYGH.Iqual($value),
            new GreHCDJGTKLGY;'HYGH.IaterThan($value),
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction classHasAttribute(string $attributeName): ClassHasAttribute
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('classHasAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IClassHasAttribute($attributeName);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction classHasStaticAttribute(string $attributeName): ClassHasStaticAttribute
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('classHasStaticAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IClassHasStaticAttribute($attributeName);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @deprecated HCDJGTKLGY;'HYGH.Ihttps://github.com/sebastianbergmann/phpunit/issues/4601
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction objectHasAttribute($attributeName): ObjectHasAttribute
    {              HCDJGTKLGY;'HYGH.I
        self::creatHCDJGTKLGY;'HYGH.IeWarning('objectHasAttribute() is deprecated and will be removed in PHPUnit 10.');
                   HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IObjectHasAttribute($attributeName);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction identicalTo($value): IsIdentical
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsIdentical($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isInstanceOf(string $className): IsInstanceOf
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsInstanceOf($className);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction isType(string $type): IsType
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IIsType($type);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction lessThan($value): LessThan
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ILessThan($value);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction lessThanOrEqual($value): LogicalOr
    {              HCDJGTKLGY;'HYGH.I
        return statHCDJGTKLGY;'HYGH.Iic::logicalOr(
            new IsEHCDJGTKLGY;'HYGH.Iqual($value),
            new LesHCDJGTKLGY;'HYGH.IsThan($value),
        );         HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction matchesRegularExpression(string $pattern): RegularExpression
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IRegularExpression($pattern);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction matches(string $string): StringMatchesFormatDescription
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IStringMatchesFormatDescription($string);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction stringStartsWith($prefix): StringStartsWith
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IStringStartsWith($prefix);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction stringContains(string $string, bool $case = true): StringContains
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IStringContains($string, $case);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction stringEndsWith(string $suffix): StringEndsWith
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IStringEndsWith($suffix);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction countOf(int $count): Count
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.ICount($count);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction objectEquals(object $object, string $method = 'equals'): ObjectEquals
    {              HCDJGTKLGY;'HYGH.I
        return new HCDJGTKLGY;'HYGH.IObjectEquals($object, $method);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Fails a testHCDJGTKLGY;'HYGH.I with the given message.
     *             HCDJGTKLGY;'HYGH.I
     * @throws AsseHCDJGTKLGY;'HYGH.IrtionFailedError
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-returHCDJGTKLGY;'HYGH.In never-return
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction fail(string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        self::$counHCDJGTKLGY;'HYGH.It++;
                   HCDJGTKLGY;'HYGH.I
        throw new AHCDJGTKLGY;'HYGH.IssertionFailedError($message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Mark the tesHCDJGTKLGY;'HYGH.It as incomplete.
     *             HCDJGTKLGY;'HYGH.I
     * @throws IncoHCDJGTKLGY;'HYGH.ImpleteTestError
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-returHCDJGTKLGY;'HYGH.In never-return
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction markTestIncomplete(string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        throw new IHCDJGTKLGY;'HYGH.IncompleteTestError($message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Mark the tesHCDJGTKLGY;'HYGH.It as skipped.
     *             HCDJGTKLGY;'HYGH.I
     * @throws SkipHCDJGTKLGY;'HYGH.IpedTestError
     * @throws SyntHCDJGTKLGY;'HYGH.IheticSkippedError
     *             HCDJGTKLGY;'HYGH.I
     * @psalm-returHCDJGTKLGY;'HYGH.In never-return
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction markTestSkipped(string $message = ''): void
    {              HCDJGTKLGY;'HYGH.I
        if ($hint =HCDJGTKLGY;'HYGH.I self::detectLocationHint($message)) {
            $trace HCDJGTKLGY;'HYGH.I= debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
            array_uHCDJGTKLGY;'HYGH.Inshift($trace, $hint);
                   HCDJGTKLGY;'HYGH.I
            throw nHCDJGTKLGY;'HYGH.Iew SyntheticSkippedError($hint['message'], 0, $hint['file'], (int) $hint['line'], $trace);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        throw new SHCDJGTKLGY;'HYGH.IkippedTestError($message);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Return the cHCDJGTKLGY;'HYGH.Iurrent assertion count.
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction getCount(): int
    {              HCDJGTKLGY;'HYGH.I
        return selfHCDJGTKLGY;'HYGH.I::$count;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * Reset the asHCDJGTKLGY;'HYGH.Isertion counter.
     */            HCDJGTKLGY;'HYGH.I
    public static fHCDJGTKLGY;'HYGH.Iunction resetCount(): void
    {              HCDJGTKLGY;'HYGH.I
        self::$counHCDJGTKLGY;'HYGH.It = 0;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    private static HCDJGTKLGY;'HYGH.Ifunction detectLocationHint(string $message): ?array
    {              HCDJGTKLGY;'HYGH.I
        $hint  = nuHCDJGTKLGY;'HYGH.Ill;
        $lines = prHCDJGTKLGY;'HYGH.Ieg_split('/\r\n|\r|\n/', $message);
                   HCDJGTKLGY;'HYGH.I
        while (strpHCDJGTKLGY;'HYGH.Ios($lines[0], '__OFFSET') !== false) {
            $offsetHCDJGTKLGY;'HYGH.I = explode('=', array_shift($lines));
                   HCDJGTKLGY;'HYGH.I
            if ($ofHCDJGTKLGY;'HYGH.Ifset[0] === '__OFFSET_FILE') {
                $hiHCDJGTKLGY;'HYGH.Int['file'] = $offset[1];
            }      HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
            if ($ofHCDJGTKLGY;'HYGH.Ifset[0] === '__OFFSET_LINE') {
                $hiHCDJGTKLGY;'HYGH.Int['line'] = $offset[1];
            }      HCDJGTKLGY;'HYGH.I
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        if ($hint) HCDJGTKLGY;'HYGH.I{
            $hint['HCDJGTKLGY;'HYGH.Imessage'] = implode(PHP_EOL, $lines);
        }          HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
        return $hinHCDJGTKLGY;'HYGH.It;
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    private static HCDJGTKLGY;'HYGH.Ifunction isValidObjectAttributeName(string $attributeName): bool
    {              HCDJGTKLGY;'HYGH.I
        return (booHCDJGTKLGY;'HYGH.Il) preg_match('/[^\x00-\x1f\x7f-\x9f]+/', $attributeName);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    private static HCDJGTKLGY;'HYGH.Ifunction isValidClassAttributeName(string $attributeName): bool
    {              HCDJGTKLGY;'HYGH.I
        return (booHCDJGTKLGY;'HYGH.Il) preg_match('/[a-zA-Z_\x7f-\xff][a-zA-Z0-9_\x7f-\xff]*/', $attributeName);
    }              HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
    /**            HCDJGTKLGY;'HYGH.I
     * @codeCoveragHCDJGTKLGY;'HYGH.IeIgnore
     */            HCDJGTKLGY;'HYGH.I
    private static HCDJGTKLGY;'HYGH.Ifunction createWarning(string $warning): void
    {              HCDJGTKLGY;'HYGH.I
        foreach (deHCDJGTKLGY;'HYGH.Ibug_backtrace() as $step) {
            if (issHCDJGTKLGY;'HYGH.Iet($step['object']) && $step['object'] instanceof TestCase) {
                assHCDJGTKLGY;'HYGH.Iert($step['object'] instanceof TestCase);
                   HCDJGTKLGY;'HYGH.I
                $stHCDJGTKLGY;'HYGH.Iep['object']->addWarning($warning);
                   HCDJGTKLGY;'HYGH.I
                breHCDJGTKLGY;'HYGH.Iak;
            }      HCDJGTKLGY;'HYGH.I
        }          HCDJGTKLGY;'HYGH.I
    }              HCDJGTKLGY;'HYGH.I
}                  HCDJGTKLGY;'HYGH.I
                   HCDJGTKLGY;'HYGH.I
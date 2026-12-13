<?php
/**
 * Ramsey，Uuid，数学，舍入模式
 */

/**
 * This file was originally part of brick/math
 *
 * Copyright (c) 2013-present Benjamin Morel
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 *
 * @link https://github.com/brick/math brick/math at GitHub
 */

declare(strict_types=1);

namespace Ramsey\Uuid\Math;

/**
 * Specifies a rounding behavior for numerical operations capable of discarding precision.
 * 为能够丢弃精度的数值运算指定舍入行为。
 *
 * Each rounding mode indicates how the least significant returned digit of a rounded result is to be calculated. If
 * fewer digits are returned than the digits needed to represent the exact numerical result, the discarded digits will
 * be referred to as the discarded fraction regardless of the digits' contribution to the value of the number. In other
 * words, considered as a numerical value, the discarded fraction could have an absolute value greater than one.
 * 每种舍入模式都指示如何计算舍入结果中最低的有效数字。如果返回的位数少于表示精确数值结果所需的位数，则被舍弃的位数无论其对数值有何影响，都称为舍弃部分。换言之，若将其视为数值，被丢弃的分数部分的绝对值可能大于 1。
 */
final class RoundingMode
{
    /**
     * Asserts that the requested operation has an exact result; hence no rounding is necessary.
	 * 断言所请求的操作具有确切的结果；因此不需要舍入。
     */
    public const UNNECESSARY = 0;

    /**
     * Rounds away from zero.
	 * 四舍五入到零。
     *
     * Always increments the digit prior to a nonzero discarded fraction. Note that this rounding mode never decreases
     * the magnitude of the calculated value.
	 * 始终递增前一位数字。
     */
    public const UP = 1;

    /**
     * Rounds towards zero.
	 * 向零四舍五入。
     *
     * Never increments the digit prior to a discarded fraction (i.e., truncates). Note that this rounding mode never
     * increases the magnitude of the calculated value.
     */
    public const DOWN = 2;

    /**
     * Rounds towards positive infinity.
	 * 趋于正无穷。
     *
     * If the result is positive, behaves as for UP; if negative, behaves as for DOWN. Note that this rounding mode
     * never decreases the calculated value.
	 * 如果结果为正，则按 UP 模式处理；如果为负，则按 DOWN 模式处理。请注意，此舍入模式绝不会使计算结果减小。
     */
    public const CEILING = 3;

    /**
     * Rounds towards negative infinity.
	 * 趋于负无穷。
     *
     * If the result is positive, behave as for DOWN; if negative, behave as for UP. Note that this rounding mode never
     * increases the calculated value.
     */
    public const FLOOR = 4;

    /**
     * Rounds towards "nearest neighbor" unless both neighbors are equidistant, in which case round up.
	 * 向“最近邻居”舍入，除非两个邻居距离相等，在这种情况下，舍入。
     *
     * Behaves as for UP if the discarded fraction is >= 0.5; otherwise, behaves as for DOWN. Note that this is the
     * rounding mode commonly taught at school.
     */
    public const HALF_UP = 5;

    /**
     * Rounds towards "nearest neighbor" unless both neighbors are equidistant, in which case round down.
	 * 向“最近邻”舍入，除非两个近邻的距离相等，在这种情况下，舍入向下。
     *
     * Behaves as for UP if the discarded fraction is > 0.5; otherwise, behaves as for DOWN.
     */
    public const HALF_DOWN = 6;

    /**
     * Rounds towards "nearest neighbor" unless both neighbors are equidistant, in which case round towards positive infinity.
	 * 向“最近邻”四舍五入，除非两个近邻的距离相等，在这种情况下，四舍五入到正无穷。
     *
     * If the result is positive, behaves as for HALF_UP; if negative, behaves as for HALF_DOWN.
     */
    public const HALF_CEILING = 7;

    /**
     * Rounds towards "nearest neighbor" unless both neighbors are equidistant, in which case round towards negative infinity.
	 * 向“最近邻”四舍五入，除非两个近邻的距离相等，在这种情况下，向负无穷四舍五入。
     *
     * If the result is positive, behaves as for HALF_DOWN; if negative, behaves as for HALF_UP.
     */
    public const HALF_FLOOR = 8;

    /**
     * Rounds towards the "nearest neighbor" unless both neighbors are equidistant, in which case rounds towards the even neighbor.
	 * 向“最近邻居”舍入，除非两个邻居是等距的，在这种情况下，向偶数邻居舍入。
     *
     * Behaves as for HALF_UP if the digit to the left of the discarded fraction is odd; behaves as for HALF_DOWN if it's even.
     *
     * Note that this is the rounding mode that statistically minimizes cumulative error when applied repeatedly over a
     * sequence of calculations. It is sometimes known as "Banker's rounding", and is chiefly used in the USA.
     */
    public const HALF_EVEN = 9;

    /**
     * Private constructor. This class is not instantiable.
	 * 私有构造函数。这个类不可实例化。
     *
     * @codeCoverageIgnore
     */
    private function __construct()
    {
    }
}

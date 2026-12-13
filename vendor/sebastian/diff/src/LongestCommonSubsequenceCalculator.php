<?php declare(strict_types=1);

/**
 * SebastianBergmann，Diff，LongestCommonSubsequenceCalculator
 */

/*
 * This file is part of sebastian/diff.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace SebastianBergmann\Diff;

interface LongestCommonSubsequenceCalculator
{
    /**
     * Calculates the longest common subsequence of two arrays.
	 * 计算两个数组的最长公共子序列
     */
    public function calculate(array $from, array $to): array;
}

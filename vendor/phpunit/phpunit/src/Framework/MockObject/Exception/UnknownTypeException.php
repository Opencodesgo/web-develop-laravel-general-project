<?php declare(strict_types=1);

/**
 * PHPUnit，框架，模拟对象，未知类型异常
 */

/*
 * This file is part of PHPUnit.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\Framework\MockObject;

use function sprintf;

/**
 * @internal This class is not covered by the backward compatibility promise for PHPUnit
 */
final class UnknownTypeException extends \PHPUnit\Framework\Exception implements Exception
{
    public function __construct(string $type)
    {
        parent::__construct(
            sprintf(
                'Class or interface "%s" does not exist',
                $type,
            ),
        );
    }
}

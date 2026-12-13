<?php
/**
 * Ramsey，集合，异常，无效的属性或方法
 */

/**
 * This file is part of the ramsey/collection library
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @copyright Copyright (c) Ben Ramsey <ben@benramsey.com>
 * @license http://opensource.org/licenses/MIT MIT
 */

declare(strict_types=1);

namespace Ramsey\Collection\Exception;

use RuntimeException;

/**
 * Thrown when attempting to evaluate a property, method, or array key
 * that doesn't exist on an element or cannot otherwise be evaluated in the
 * current context.
 * 在尝试求值时抛出，该元素上不存在该属性、方法或数组键，或者无法在当前上下文中求值。
 */
class InvalidPropertyOrMethod extends RuntimeException implements CollectionException
{
}

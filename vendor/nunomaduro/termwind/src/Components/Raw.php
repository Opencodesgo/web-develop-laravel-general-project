<?php
/**
 * Termwind，组件，Raw
 */

declare(strict_types=1);

namespace Termwind\Components;

/**
 * @internal
 */
final class Raw extends Element
{
    /**
     * Get the string representation of the element.
	 * 获取元素的字符串表示
     */
    public function toString(): string
    {
        return is_array($this->content) ? implode('', $this->content) : $this->content;
    }
}

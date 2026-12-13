<?php declare(strict_types=1);

/**
 * PhpParser，节点，标量，MagicConst
 */

namespace PhpParser\Node\Scalar;

use PhpParser\Node\Scalar;

abstract class MagicConst extends Scalar {
    /**
     * Constructs a magic constant node.
	 * 构造一个神奇的常量节点
     *
     * @param array<string, mixed> $attributes Additional attributes
     */
    public function __construct(array $attributes = []) {
        $this->attributes = $attributes;
    }

    public function getSubNodeNames(): array {
        return [];
    }

    /**
     * Get name of magic constant.
	 * 获取魔法常量的名称
     *
     * @return string Name of magic constant
     */
    abstract public function getName(): string;
}

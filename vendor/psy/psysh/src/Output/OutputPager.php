<?php
/**
 * Psy，输出，输出页
 */

/*
 * This file is part of Psy Shell.
 *
 * (c) 2012-2023 Justin Hileman
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Psy\Output;

use Symfony\Component\Console\Output\OutputInterface;

/**
 * An output pager is much the same as a regular OutputInterface, but allows
 * the stream to be flushed to a pager periodically.
 * 输出分页器与普通 OutputInterface 基本相同，但会定期将数据流刷新到分页器中。
 */
interface OutputPager extends OutputInterface
{
    /**
     * Close the current pager process.
	 * 关闭当前寻呼机进程
     */
    public function close();
}

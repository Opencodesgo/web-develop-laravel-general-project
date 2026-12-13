<?php declare(strict_types=1);

/**
 * PHPUnit，Util，Test Dox，Text结果打印机
 */

/*
 * This file is part of PHPUnit.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\Util\TestDox;

use PHPUnit\Framework\TestResult;

/**
 * @internal This class is not covered by the backward compatibility promise for PHPUnit
 */
final class TextResultPrinter extends ResultPrinter
{
    public function printResult(TestResult $result): void
    {
    }

    /**
     * Handler for 'start class' event.
	 * “启动类”事件的处理程序
     */
    protected function startClass(string $name): void
    {
        $this->write($this->currentTestClassPrettified . "\n");
    }

    /**
     * Handler for 'on test' event.
	 * 处理“测试”事件的处理程序
     */
    protected function onTest(string $name, bool $success = true): void
    {
        if ($success) {
            $this->write(' [x] ');
        } else {
            $this->write(' [ ] ');
        }

        $this->write($name . "\n");
    }

    /**
     * Handler for 'end class' event.
	 * “结束类”事件的处理程序
     */
    protected function endClass(string $name): void
    {
        $this->write("\n");
    }
}

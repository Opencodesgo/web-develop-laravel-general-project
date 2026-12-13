<?php
/**
 * Psy，执行循环闭包
 */

/*
 * This file is part of Psy Shell.
 *
 * (c) 2012-2023 Justin Hileman
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Psy;

use Psy\Exception\BreakException;
use Psy\Exception\ThrowUpException;

/**
 * The Psy Shell's execution loop scope.
 * Psy Shell 的执行循环范围。
 *
 * @todo Switch ExecutionClosure to a generator and get rid of the duplicate closure implementations?
 */
class ExecutionLoopClosure extends ExecutionClosure
{
    /**
     * @param Shell $__psysh__
     */
    public function __construct(Shell $__psysh__)
    {
        $this->setClosure($__psysh__, function () use ($__psysh__) {
            // Restore execution scope variables
            \extract($__psysh__->getScopeVariables(false));

            while (true) {
                $__psysh__->beforeLoop();

                try {
                    $__psysh__->getInput();

                    try {
                        // Pull in any new execution scope variables
						// 拉入任何新的执行范围变量
                        if ($__psysh__->getLastExecSuccess()) {
                            \extract($__psysh__->getScopeVariablesDiff(\get_defined_vars()));
                        }

                        // Buffer stdout; we'll need it later
						// 缓冲stdout;我们以后会用到它的。
                        \ob_start([$__psysh__, 'writeStdout'], 1);

                        // Convert all errors to exceptions
						// 将所有错误转换为异常
                        \set_error_handler([$__psysh__, 'handleError']);

                        // Evaluate the current code buffer
						// 求当前代码缓冲区的值
                        $_ = eval($__psysh__->onExecute($__psysh__->flushCode() ?: ExecutionClosure::NOOP_INPUT));
                    } catch (\Throwable $_e) {
                        // Clean up on our way out.
                        if (\ob_get_level() > 0) {
                            \ob_end_clean();
                        }

                        throw $_e;
                    } finally {
                        // Won't be needing this anymore
						// 再也不需要这个了
                        \restore_error_handler();
                    }

                    // Flush stdout (write to shell output, plus save to magic variable)
					// 刷新标准输出（写入shell输出，并保存到魔术变量）。
                    \ob_end_flush();

                    // Save execution scope variables for next time
					// 保存执行范围变量以备下次使用
                    $__psysh__->setScopeVariables(\get_defined_vars());

                    $__psysh__->writeReturnValue($_);
                } catch (BreakException $_e) {
                    $__psysh__->writeException($_e);

                    return;
                } catch (ThrowUpException $_e) {
                    $__psysh__->writeException($_e);

                    throw $_e;
                } catch (\Throwable $_e) {
                    $__psysh__->writeException($_e);
                }

                $__psysh__->afterLoop();
            }
        });
    }
}

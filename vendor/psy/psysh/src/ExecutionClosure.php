<?php
/**
 * Psy，执行闭包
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

/**
 * The Psy Shell's execution scope.
 * Psy Shell 的执行范围。
 */
class ExecutionClosure
{
    const NOOP_INPUT = 'return null;';

    private \Closure $closure;

    /**
     * @param Shell $__psysh__
     */
    public function __construct(Shell $__psysh__)
    {
        $this->setClosure($__psysh__, function () use ($__psysh__) {
            try {
                // Restore execution scope variables
				// 恢复执行范围变量
                \extract($__psysh__->getScopeVariables(false));

                // Buffer stdout; we'll need it later
				// 缓冲stdout;我们以后会用到它的。
                \ob_start([$__psysh__, 'writeStdout'], 1);

                // Convert all errors to exceptions
				// 将所有错误转换为异常
                \set_error_handler([$__psysh__, 'handleError']);

                // Evaluate the current code buffer
				// 求当前代码缓冲区的值
                $_ = eval($__psysh__->onExecute($__psysh__->flushCode() ?: self::NOOP_INPUT));
            } catch (\Throwable $_e) {
                // Clean up on our way out.
				// 出去的时候打扫干净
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

            return $_;
        });
    }

    /**
     * Set the closure instance.
	 * 设置闭包实例
     *
     * @param Shell    $shell
     * @param \Closure $closure
     */
    protected function setClosure(Shell $shell, \Closure $closure)
    {
        $that = $shell->getBoundObject();

        if (\is_object($that)) {
            $this->closure = $closure->bindTo($that, \get_class($that));
        } else {
            $this->closure = $closure->bindTo(null, $shell->getBoundClass());
        }
    }

    /**
     * Go go gadget closure.
	 * Go Go gadget关闭
     *
     * @return mixed
     */
    public function execute()
    {
        $closure = $this->closure;

        return $closure();
    }
}

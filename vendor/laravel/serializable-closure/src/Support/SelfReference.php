<?php
/**
 * Laravel，可序列化闭包，支持，自参照
 */

namespace Laravel\SerializableClosure\Support;

class SelfReference
{
    /**
     * The unique hash representing the object.
	 * 表示对象的惟一哈希
     *
     * @var string
     */
    public $hash;

    /**
     * Creates a new self reference instance.
	 * 创建一个新的自引用实例
     *
     * @param  string  $hash
     * @return void
     */
    public function __construct($hash)
    {
        $this->hash = $hash;
    }
}

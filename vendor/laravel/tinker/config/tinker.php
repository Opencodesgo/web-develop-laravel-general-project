<?php
/**
 * Laravel，Tinker，tinker
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Console Commands	控制台命令
    |--------------------------------------------------------------------------
    |
    | This option allows you to add additional Artisan commands that should
    | be available within the Tinker environment. Once the command is in
    | this array you may execute the command in Tinker using its name.
	| 这个选项允许您添加额外的Artisan命令,该命令应该在Tinker环境中可用。一旦命令在这个数组中,您可以使用它的名称执行Tinker中的命令。
    |
    */

    'commands' => [
        // App\Console\Commands\ExampleCommand::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto Aliased Classes	自动别名类
    |--------------------------------------------------------------------------
    |
    | Tinker will not automatically alias classes in your vendor namespaces
    | but you may explicitly allow a subset of classes to get aliased by
    | adding the names of each of those classes to the following list.
	| Tinker不会在您的供应商名称空间自动使用别名类,但您可以显式地允许一个类的子集通过将这些类的名称添加到下面的列表来获得别名。
    |
    */

    'alias' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Classes That Should Not Be Aliased	不应该被别名的类
    |--------------------------------------------------------------------------
    |
    | Typically, Tinker automatically aliases classes as you require them in
    | Tinker. However, you may wish to never alias certain classes, which
    | you may accomplish by listing the classes in the following array.
	| 通常,Tinker自动别名,因为您需要它们inTinker。但是,您可能希望永远不要别名某些类,您可以通过在下面的数组中列出类来完成这一点。
    |
    */

    'dont_alias' => [
        'App\Nova',
    ],

];

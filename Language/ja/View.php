<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter 4 framework.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

// View language settings
return [
    'invalidCellMethod'     => '{class}::{method} は有効なメソッドではありません。', // '{class}::{method} is not a valid method.'
    'missingCellParameters' => '{class}::{method} にはパラメータがありません。', // '{class}::{method} has no params.'
    'invalidCellParameter'  => '"{0}" は有効なパラメータ名ではありません。', // '"{0}" is not a valid param name.'
    'noCellClass'           => 'ビューセルクラスは提供されていません。', // 'No view cell class provided.'
    'invalidCellClass'      => 'ビューセルクラス "{0}" を見つけることができません。', // 'Unable to locate view cell class: "{0}".'
    'tagSyntaxError'        => 'パーサータグ "{0}" に構文エラーがあります。', // 'You have a syntax error in your Parser tags: "{0}"'
    'invalidDecoratorClass' => '"{0}" は有効なビューデコレーターではありません。', // '"{0}" is not a valid View Decorator.'
    'restrictedConditional' => '制限モードでは Parser の条件分岐は使用できません: "{0}"', // 'The Parser conditional is not allowed in restricted mode: "{0}"'
];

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

// Format language settings
return [
    'invalidFormatter' => '"{0}" は有効なフォーマッタクラスではありません。', // '"{0}" is not a valid Formatter class.'
    'invalidJSON'      => 'JSON文字列のパースに失敗しました。エラー: {0}', // 'Failed to parse JSON string. Error: {0}'
    'invalidMime'      => 'MIMEタイプ "{0}" が、フォーマッタに定義されていません。', // 'No Formatter defined for mime type: "{0}".'
    'invalidXMLValue'  => '"{0}" 型の値を XML 出力用の文字列に変換できません。', // 'Cannot convert the value of type "{0}" to a string for XML output.'
    'missingExtension' => 'XMLをフォーマットするにはSimpleXML拡張機能が必要です。', // 'The SimpleXML extension is required to format XML.'
];

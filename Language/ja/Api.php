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

// API language settings
return [
    'invalidFields'       => '無効なフィールドがリクエストされました: {0}', // 'Invalid field requested: {0}'
    'invalidIncludes'     => '無効なインクルードがリクエストされました: {0}', // 'Invalid include requested: {0}'
    'missingInclude'      => 'インクルードメソッドがありません: {0}', // 'Missing include method for: {0}'
    'transformerNotFound' => 'Transformer クラス "{0}" が見つかりません。', // 'Transformer class \'{0}\' not found.'
    'invalidTransformer'  => 'Transformer クラス "{0}" は TransformerInterface を実装しなければなりません。', // 'Transformer class \'{0}\' must implement TransformerInterface.'
];

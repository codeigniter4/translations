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

// CLI language settings
return [
    'altCommandPlural'   => 'Вы подразумевали один из этих?',
    'altCommandSingular' => 'Вы подразумевали этот?',
    'commandNotFound'    => 'Команда "{0}" не найдена.',
    'generator'          => [
        'cancelOperation' => 'Операция была отменена.',
        'className'       => [
            'cell'        => 'Имя класса ячейки',
            'command'     => 'Имя класса команды',
            'config'      => 'Имя класса конфигурации',
            'controller'  => 'Имя класса контроллера',
            'default'     => 'Имя класса',
            'entity'      => 'Имя класса сущности',
            'filter'      => 'Имя класса фильтра',
            'migration'   => 'Имя класса миграции',
            'model'       => 'Имя класса модели',
            'seeder'      => 'Имя класса Seeder`а',
            'test'        => 'Имя тестового класса',
            'transformer' => 'Имя класса трансформера',
            'validation'  => 'Имя класса валидации',
        ],
        'commandType'              => 'Тип команды',
        'databaseGroup'            => 'Группа базы данных',
        'fileCreate'               => 'Создан файл: {0}',
        'fileError'                => 'Ошибка при создании файла: "{0}"',
        'fileExist'                => 'Файл существует: "{0}"',
        'fileOverwrite'            => 'Файл перезаписан: "{0}"',
        'parentClass'              => 'Родительский класс',
        'returnType'               => 'Возвращаемый тип',
        'tableName'                => 'Имя таблицы',
        'undefinedDatabaseGroup'   => 'Группа "{0}" для базы данных не определена.',
        'unsupportedSessionDriver' => 'Хранение сессий в базе данных поддерживаются только в MySQLi и Postgre. Группа базы данных "{0}" использует драйвер "{1}".',
        'usingCINamespace'         => 'Предупреждение: Использование пространства имён "CodeIgniter" создаст файл в системной директории.',
        'viewName'                 => [
            'cell' => 'Имя представления ячейки',
        ],
    ],
    'helpArguments'       => 'Аргументы:',
    'helpDescription'     => 'Описание:',
    'helpOptions'         => 'Опции:',
    'helpUsage'           => 'Использование:',
    'inputEnded'          => 'Ввод завершился до того, как был получен корректный ответ.',
    'invalidColor'        => 'Недопустимый "{0}" цвет: "{1}".',
    'namespaceNotDefined' => 'Пространство имён "{0}" не определено.',
    'signals'             => [
        'noPcntlExtension' => 'Расширение PCNTL не установлено. Обработка сигналов отключена.',
        'noPosixExtension' => 'Обработка SIGTSTP/SIGCONT требует расширение POSIX. Эти сигналы будут удалены из системы регистрации.',
        'failedSignal'     => 'Не удалось зарегистрировать обработчик для сигнала: "{0}".',
    ],
];

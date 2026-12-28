<?php

$dictionary = array(
	'ORVIBO_MODULE_STATUS' => 'Статус модуля:',
	'ORVIBO_ENABLED' => 'УВІМКНЕНО',
	'ORVIBO_DISABLED' => 'ВИМКНЕНО',
	'ORVIBO_DISCOVER' => 'Виявити',
	'ORVIBO_API_HOST' => 'API-хост (локальна IP-адреса):',
	'ORVIBO_API_ENABLE' => 'Увімкнути API:',
	'ORVIBO_TYPE_IR' => 'ІЧ/РЧ передавач',
	'ORVIBO_TYPE_SOCKET' => 'Розетка',
	'ORVIBO_LEARNING' => 'Навчання',
	'ORVIBO_VALUE_IR' => 'Значення IR:',
	'ORVIBO_LEARN_IR' => 'Вивчити IR',
	'ORVIBO_TEST_IR' => 'Перевірити IR',
	'ORVIBO_VALUE_RF' => 'Значення RF:',
	'ORVIBO_LEARN_RF' => 'Вивчити RF',
	'ORVIBO_VALUE' => 'Значення:',
	'ORVIBO_SWITCH' => 'Перемкнути',
	'ORVIBO_BUTTON_PRESSED' => 'Натискання кнопки',
	'ORVIBO_BUTTON_PRESSED_CODE' => 'Код натискання кнопки:',
	'ORVIBO_LOG_SENDING_IR' => 'Надсилання IR: %s',
	'ORVIBO_LOG_LEARN_ERROR' => 'Помилка ввімкнення режиму навчання IR',
	'ORVIBO_LOG_LEARN_ASKED' => 'Запитано режим навчання IR',
	'ORVIBO_LOG_DISCOVER' => 'Надсилання пакета пошуку',
	'ORVIBO_LOG_MULTICAST' => 'Надсилання multicast: %s',
	'ORVIBO_LOG_UNKNOWN_MAC' => 'Невідома MAC-адреса від %s: %s',
	'ORVIBO_LOG_COMMAND' => 'Команда від %s : %s',
	'ORVIBO_LOG_NAME_REQUEST' => 'Надсилання запиту імені: %s',
	'ORVIBO_LOG_LEARN_RESULT' => 'Результат навчання: %s',
	'ORVIBO_LOG_RUNNING' => 'запущено %s',
	'ORVIBO_LOG_SOCKET_CREATED' => 'Сокет створено',
	'ORVIBO_LOG_SOCKET_BIND_OK' => 'Сокет прив’язано (%s:%s) OK',
	'ORVIBO_LOG_CREATE_FAIL' => 'Не вдалося створити сокет: [%s] %s',
	'ORVIBO_LOG_BIND_FAIL' => 'Не вдалося прив’язати сокет: [%s] %s',
	'ORVIBO_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

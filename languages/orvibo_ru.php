<?php

$dictionary = array(
	'ORVIBO_MODULE_STATUS' => 'Статус модуля:',
	'ORVIBO_ENABLED' => 'ВКЛЮЧЕНО',
	'ORVIBO_DISABLED' => 'ОТКЛЮЧЕНО',
	'ORVIBO_DISCOVER' => 'Обнаружить',
	'ORVIBO_API_HOST' => 'API-хост (локальный IP-адрес):',
	'ORVIBO_API_ENABLE' => 'Включить API:',
	'ORVIBO_TYPE_IR' => 'ИК/РЧ передатчик',
	'ORVIBO_TYPE_SOCKET' => 'Розетка',
	'ORVIBO_LEARNING' => 'Обучение',
	'ORVIBO_VALUE_IR' => 'Значение IR:',
	'ORVIBO_LEARN_IR' => 'Изучить IR',
	'ORVIBO_TEST_IR' => 'Проверить IR',
	'ORVIBO_VALUE_RF' => 'Значение RF:',
	'ORVIBO_LEARN_RF' => 'Изучить RF',
	'ORVIBO_VALUE' => 'Значение:',
	'ORVIBO_SWITCH' => 'Переключить',
	'ORVIBO_BUTTON_PRESSED' => 'Нажатие кнопки',
	'ORVIBO_BUTTON_PRESSED_CODE' => 'Код нажатия кнопки:',
	'ORVIBO_LOG_SENDING_IR' => 'Отправка IR: %s',
	'ORVIBO_LOG_LEARN_ERROR' => 'Ошибка включения режима обучения IR',
	'ORVIBO_LOG_LEARN_ASKED' => 'Запрошен режим обучения IR',
	'ORVIBO_LOG_DISCOVER' => 'Отправка пакета поиска',
	'ORVIBO_LOG_MULTICAST' => 'Отправка multicast: %s',
	'ORVIBO_LOG_UNKNOWN_MAC' => 'Неизвестный MAC-адрес от %s: %s',
	'ORVIBO_LOG_COMMAND' => 'Команда от %s : %s',
	'ORVIBO_LOG_NAME_REQUEST' => 'Отправка запроса имени: %s',
	'ORVIBO_LOG_LEARN_RESULT' => 'Результат обучения: %s',
	'ORVIBO_LOG_RUNNING' => 'запущен %s',
	'ORVIBO_LOG_SOCKET_CREATED' => 'Сокет создан',
	'ORVIBO_LOG_SOCKET_BIND_OK' => 'Сокет привязан (%s:%s) OK',
	'ORVIBO_LOG_CREATE_FAIL' => 'Не удалось создать сокет: [%s] %s',
	'ORVIBO_LOG_BIND_FAIL' => 'Не удалось привязать сокет: [%s] %s',
	'ORVIBO_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

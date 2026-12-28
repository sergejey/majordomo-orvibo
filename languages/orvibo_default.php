<?php

$dictionary = array(
	'ORVIBO_MODULE_STATUS' => 'Module status:',
	'ORVIBO_ENABLED' => 'ENABLED',
	'ORVIBO_DISABLED' => 'DISABLED',
	'ORVIBO_DISCOVER' => 'Discover',
	'ORVIBO_API_HOST' => 'API Host (local IP address):',
	'ORVIBO_API_ENABLE' => 'API Enable:',
	'ORVIBO_TYPE_IR' => 'IR/RF Transmitter',
	'ORVIBO_TYPE_SOCKET' => 'Socket',
	'ORVIBO_LEARNING' => 'Learning',
	'ORVIBO_VALUE_IR' => 'Value IR:',
	'ORVIBO_LEARN_IR' => 'Learn IR',
	'ORVIBO_TEST_IR' => 'Test IR',
	'ORVIBO_VALUE_RF' => 'Value RF:',
	'ORVIBO_LEARN_RF' => 'Learn RF',
	'ORVIBO_VALUE' => 'Value:',
	'ORVIBO_SWITCH' => 'Switch',
	'ORVIBO_BUTTON_PRESSED' => 'Button pressed',
	'ORVIBO_BUTTON_PRESSED_CODE' => 'Button pressed code:',
	'ORVIBO_LOG_SENDING_IR' => 'Sending IR: %s',
	'ORVIBO_LOG_LEARN_ERROR' => 'Error setting IR learning mode',
	'ORVIBO_LOG_LEARN_ASKED' => 'IR learning mode asked',
	'ORVIBO_LOG_DISCOVER' => 'Sending discovery packet',
	'ORVIBO_LOG_MULTICAST' => 'Sending multicast: %s',
	'ORVIBO_LOG_UNKNOWN_MAC' => 'Unknown macAddress from %s: %s',
	'ORVIBO_LOG_COMMAND' => 'Command from %s : %s',
	'ORVIBO_LOG_NAME_REQUEST' => 'Sending name request: %s',
	'ORVIBO_LOG_LEARN_RESULT' => 'Learning result: %s',
	'ORVIBO_LOG_RUNNING' => 'running %s',
	'ORVIBO_LOG_SOCKET_CREATED' => 'Socket created',
	'ORVIBO_LOG_SOCKET_BIND_OK' => 'Socket bind (%s:%s) OK',
	'ORVIBO_LOG_CREATE_FAIL' => 'Couldn\'t create socket: [%s] %s',
	'ORVIBO_LOG_BIND_FAIL' => 'Could not bind socket : [%s] %s',
	'ORVIBO_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

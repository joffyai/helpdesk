<?php
require_once INCLUDE_DIR . 'class.plugin.php';
require_once INCLUDE_DIR . 'class.signal.php';


class HelloWorldPlugin extends Plugin {
	// point to config class above so the admin UI shows config fields
	var $config_class = "HelloWorldPluginConfig";


	/**
	* bootstrap() is called when the plugin is loaded. Use it to register signals.
	*/
	function bootstrap() {
		// Get plugin config instance
		$config = $this->getConfig();


		// Connect to ticket creation signals. We use 'model.created' (fires with the created model object)
		// and restrict connection to Ticket objects by passing 'Ticket' as the third parameter.
		Signal::connect('model.created', array($this, 'onModelCreated'), 'Ticket');


		// Also connect to the syslog signal so we can write to system logs if needed
		Signal::connect('syslog', array($this, 'onSyslog'));
	}


	/**
	* Called when a model is created. For tickets $ticket will be a Ticket object.
	*/
	function onModelCreated($ticket) {
		try {
			// Defensive: make sure the created model is a Ticket
			if (!is_object($ticket) || !method_exists($ticket, 'getId')) {
				return;
			}


			$config = $this->getConfig();
			$enabled = $config ? $config->get('hello-enabled') : true;
			if ($enabled === '0' || $enabled === false) return; // respect config


			$message = $config->get('hello-message') ?: 'Hello from osTicket plugin!';


			// Minimal action: write to PHP error_log and to the osTicket system log (syslog signal)
			$id = method_exists($ticket, 'getId') ? $ticket->getId() : 'unknown';
			$log = sprintf("[HelloWorldPlugin] Ticket #%s created - %s", $id, $message);


			// PHP error log (visible in webserver or PHP error logs)
			error_log($log);


			// Trigger osTicket 'syslog' so it shows up in Dashboard -> System Logs
			Signal::send('syslog', null, array('message' => $log, 'level' => 'INFO'));


			// OPTIONAL: If you want to append an internal note to the ticket, you can attempt it here.
			// NOTE: osTicket doesn't provide a super-simple public API to add internal notes from all contexts,
			// and doing so may require more careful use of Ticket::postReply or ThreadEntry subclasses.
			// To keep this example safe and upgrade-friendly we only log messages.


		} catch (Exception $ex) {
			error_log('[HelloWorldPlugin] Exception in onModelCreated: ' . $ex->getMessage());
		}
	}


	/**
	* Handler for generic syslog Signals. (Example: can be used to intercept core logs)
	*/
	function onSyslog($null, $info) {
		// noop - here for demonstration that you can connect to other signals
		return;
	}
}
?>
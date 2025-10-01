<?php
    require_once INCLUDE_DIR . 'class.plugin.php';


    class HelloWorldPluginConfig extends PluginConfig {
        // compatibility helper for older core translation support
        function translate() {
            if (!method_exists('Plugin', 'translate')) {
                return array(
                    function($x) { 
                        return $x; 
                    },
                    function($x, $y, $n) { 
                        return $n != 1 ? $y : $x; 
                    },
                );
            }
            return Plugin::translate('hello-world');
        }


        function getOptions() {
            list($__, $_N) = self::translate();
            return array(
                'hello-enabled' => new BooleanField(array(
                    'label' => $__('Enable Hello World logging'),
                    'hint' => $__('When enabled the plugin will log a short message when a ticket is created.'),
                )),
                'hello-message' => new TextboxField(array(
                    'label' => $__('Message'),
                    'configuration' => array('size' => 60, 'length' => 200),
                    'default' => $__('Hello from osTicket plugin!'),
                )),
            );
        }
    }
?>
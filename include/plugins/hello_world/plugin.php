<?php
return array(
    'id' => 'joffy:hello-world',
    'version' => '1.0',
    'name' => /* trans */ 'Hello World (Test) Plugin',
    'author' => 'joffy',
    'description' => /* trans */ 'Simple plugin that logs "Hello World" when a ticket is created and adds a short syslog entry.',
    'url' => '',
    // "hello.php" is the filename to load, and HelloWorldPlugin is the class name inside it
    'plugin' => 'hello.php:HelloWorldPlugin',
);
?>
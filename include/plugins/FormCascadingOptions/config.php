<?php
require_once INCLUDE_DIR . 'class.plugin.php';

class FormCascadingOptionsConfig extends PluginConfig {
    function getOptions() {
        return array(
            'info' => new SectionBreakField(array(
                'label' => 'Form Cascading Options Settings',
            )),
        );
    }
}

<?php

require_once INCLUDE_DIR . 'class.plugin.php';

class FormCascadingOptionsPlugin extends Plugin {
    var $config_class = 'FormCascadingOptionsConfig';

    function bootstrap() {
        // Add hook for form rendering
        echo 0;
        Signal::connect('form.render.field', array($this, 'injectCascadingField'));
        echo 1;
    }

    function injectCascadingField($form) {
        error_log("MyPlugin Hook Triggered: " . print_r($vars, true));
        if ($form->get('name') == 'ticket') { // Apply only to ticket form
            ?>
            <div class="form-group">
                <label for="level1">Category 1</label>
                <select id="level1" name="level1" class="form-control">
                    <option value="">-- Select Category --</option>
                    <option value="hardware">Hardware</option>
                    <option value="software">Software</option>
                </select>
            </div>

            <div class="form-group">
                <label for="level2">Subcategory 1</label>
                <select id="level2" name="level2" class="form-control"></select>
            </div>

            <div class="form-group">
                <label for="level3">Detail 1</label>
                <select id="level3" name="level3" class="form-control"></select>
            </div>

            <script src="<?php echo ROOT_PATH; ?>include/plugins/FormCascadingOptions/js/cascading.js"></script>
            <?php
        }
    }
}

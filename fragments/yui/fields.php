<?php
$i = 0;
$formOutputCount = count($this->objparams['form_output']);
$hasSubmit = false;

foreach ($this->objparams['form_output'] as $index => $field) {
    if ($i === 0) {
        /** customize wrapper if needed */
        echo '<div class="yform-container"><div class="yform-row">';
    }

    if ($this->objparams['values'][$index]->type === 'submit') {
        echo '</div></div>' . $field;
        $hasSubmit = true;
    }
    else if ('fieldset' === $this->objparams['values'][$index]->type) {
        /** Fieldsets umschließen ganze Zeilen: laufende Zeile beenden, Fieldset ausgeben, neue Zeile beginnen (#16) */
        echo '</div></div>' . $field . '<div class="yform-container"><div class="yform-row">';
    }
    else if (YUi::isValueField($this->objparams['values'][$index]->type)) {
        $sql = rex_sql::factory();
        $sql->setTable(rex::getTable('yform_field'));
        $sql->setWhere(['name' => $this->objparams['values'][$index]->name, 'table_name' => $this->objparams['main_table']]);
        $sql->select();

        /** customize default width if needed */
        $defaultWidth = '100%';
        /** Felder ohne Eintrag in rex_yform_field (z. B. E-Mail-Templates) nicht verschlucken, sondern in Standardbreite ausgeben (#22) */
        $width = $sql->getRows() ? ($sql->getValue('yform_ui_width') ?: $defaultWidth) : $defaultWidth;

        /** customize column if needed */
        echo '<div class="yform-col" style="width:' . $width . ';">' . $field . '</div>';
    }
    elseif (YUi::isHtml($this->objparams['values'][$index]->type)) {
        echo $field;
    }
    else {
        /** customize column if needed */
        echo '<div class="yform-col" style="width:100%;">' . $field . '</div>';
    }

    if ($i + 1 === $formOutputCount && !$hasSubmit) {
        /** customize wrapper if needed */
        echo '</div></div>';
    }

    $i++;
}

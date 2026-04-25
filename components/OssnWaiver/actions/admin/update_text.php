<?php
/**
 * Action: waiver/admin/update_text
 * Saves customized waiver text. Admin only.
 */
if (!ossn_isAdminLoggedin()) {
    ossn_error_page();
    return;
}

$waiver_text = input('waiver_text');

if (empty($waiver_text)) {
    ossn_trigger_message(ossn_print('waiver:error:text_empty'), 'error');
    redirect(REF);
    return;
}

$component = new OssnComponents();
if ($component->setSettings('OssnWaiver', array('waiver_text' => $waiver_text))) {
    ossn_trigger_message(ossn_print('waiver:admin:text_saved'), 'success');
} else {
    ossn_trigger_message(ossn_print('waiver:error:save_failed'), 'error');
}

redirect(REF);

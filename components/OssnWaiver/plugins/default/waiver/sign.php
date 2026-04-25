<?php
$waiver_text    = OssnWaiver::getWaiverText();
$waiver_text_esc = htmlspecialchars($waiver_text, ENT_QUOTES, 'UTF-8');
$action_url     = ossn_site_url('action/waiver/sign');
$site_name      = ossn_site_settings('site_name');

// Generate security tokens (same as ossn input/security_token view)
$ts    = time();
$token = ossn_generate_action_token($ts);
?>
<div class="col-lg-8 col-md-10 col-sm-12 ossn-waiver-wrap">
    <div class="ossn-waiver-header">
        <h2><?php echo ossn_print('waiver:sign:heading'); ?></h2>
        <p class="ossn-waiver-intro"><?php echo ossn_print('waiver:sign:intro'); ?></p>
    </div>

    <div class="ossn-waiver-text-box">
        <pre><?php echo $waiver_text_esc; ?></pre>
    </div>

    <form method="post" action="<?php echo htmlspecialchars($action_url, ENT_QUOTES, 'UTF-8'); ?>" class="ossn-waiver-form" enctype="multipart/form-data">
        <input type="hidden" name="ossn_ts"    value="<?php echo $ts; ?>" />
        <input type="hidden" name="ossn_token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>" />

        <div class="ossn-waiver-field">
            <label for="waiver_full_name"><?php echo ossn_print('waiver:field:full_name'); ?> <span class="ossn-waiver-required">*</span></label>
            <input type="text" id="waiver_full_name" name="full_name" required maxlength="255"
                   placeholder="<?php echo ossn_print('waiver:field:full_name:placeholder'); ?>" />
        </div>

        <div class="ossn-waiver-field">
            <label for="waiver_email"><?php echo ossn_print('waiver:field:email'); ?></label>
            <input type="email" id="waiver_email" name="email" maxlength="255"
                   placeholder="<?php echo ossn_print('waiver:field:email:placeholder'); ?>" />
        </div>

        <div class="ossn-waiver-field">
            <label for="waiver_phone"><?php echo ossn_print('waiver:field:phone'); ?></label>
            <input type="tel" id="waiver_phone" name="phone" maxlength="50"
                   placeholder="<?php echo ossn_print('waiver:field:phone:placeholder'); ?>" />
        </div>

        <div class="ossn-waiver-field ossn-waiver-agree">
            <label class="ossn-waiver-checkbox-label">
                <input type="checkbox" name="agree" value="1" id="waiver_agree" required />
                <?php echo ossn_print('waiver:field:agree'); ?>
            </label>
        </div>

        <div class="ossn-waiver-field">
            <label for="waiver_signature"><?php echo ossn_print('waiver:field:signature'); ?> <span class="ossn-waiver-required">*</span></label>
            <input type="text" id="waiver_signature" name="typed_signature" required maxlength="255"
                   placeholder="<?php echo ossn_print('waiver:field:signature:placeholder'); ?>"
                   class="ossn-waiver-signature-input" />
            <small><?php echo ossn_print('waiver:field:signature:help'); ?></small>
        </div>

        <div class="ossn-waiver-field ossn-waiver-submit-row">
            <button type="submit" class="ossn-button ossn-button-submit ossn-waiver-submit">
                <?php echo ossn_print('waiver:sign:submit'); ?>
            </button>
        </div>
    </form>
</div>

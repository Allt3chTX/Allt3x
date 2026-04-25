<?php
$site_name = ossn_site_settings('site_name');
?>
<div class="col-lg-8 col-md-10 col-sm-12 ossn-waiver-wrap">
    <div class="ossn-waiver-success">
        <div class="ossn-waiver-success-icon">&#10003;</div>
        <h2><?php echo ossn_print('waiver:success:heading'); ?></h2>
        <p><?php echo ossn_print('waiver:success:message'); ?></p>
        <p class="ossn-waiver-success-site">
            <a href="<?php echo ossn_site_url(); ?>"><?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?></a>
        </p>
    </div>
</div>

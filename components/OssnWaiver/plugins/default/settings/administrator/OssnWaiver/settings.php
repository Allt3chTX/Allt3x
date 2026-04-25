<?php
if (!ossn_isAdminLoggedin()) {
    ossn_error_page();
    return;
}

$waiver       = new OssnWaiver();
$total        = $waiver->countWaivers();
$waivers      = $waiver->getAllWaivers(100, 0);
$waiver_text  = OssnWaiver::getWaiverText();
$public_link  = ossn_site_url('waiver/sign');
$update_action = ossn_site_url('action/waiver/admin/update_text', true);

$view = input('view');
if (empty($view)) {
    $view = 'signatures';
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light ossn-waiver-admin-nav">
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?php echo ($view === 'signatures') ? 'active' : ''; ?>"
                   href="<?php echo ossn_site_url('administrator/component/OssnWaiver'); ?>">
                    <?php echo ossn_print('waiver:admin:nav:signatures'); ?>
                    <span class="badge bg-secondary"><?php echo (int)$total; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($view === 'edit') ? 'active' : ''; ?>"
                   href="<?php echo ossn_site_url('administrator/component/OssnWaiver?view=edit'); ?>">
                    <?php echo ossn_print('waiver:admin:nav:edit_text'); ?>
                </a>
            </li>
        </ul>
    </div>
</nav>

<?php if ($view === 'signatures'): ?>

    <div class="ossn-waiver-admin-link-box">
        <label><?php echo ossn_print('waiver:admin:public_link'); ?></label>
        <div class="ossn-waiver-link-row">
            <input type="text" id="ossn-waiver-public-link" readonly
                   value="<?php echo htmlspecialchars($public_link, ENT_QUOTES, 'UTF-8'); ?>"
                   class="ossn-waiver-link-input" />
            <button type="button" class="ossn-button ossn-waiver-copy-btn"
                    onclick="ossn_waiver_copy_link()">
                <?php echo ossn_print('waiver:admin:copy_link'); ?>
            </button>
        </div>
        <small><?php echo ossn_print('waiver:admin:public_link:help'); ?></small>
    </div>

    <?php if ($waivers && count($waivers) > 0): ?>
    <div class="ossn-waiver-admin-table-wrap">
        <table class="ossn-waiver-admin-table table table-striped">
            <thead>
                <tr>
                    <th><?php echo ossn_print('waiver:col:date'); ?></th>
                    <th><?php echo ossn_print('waiver:col:name'); ?></th>
                    <th><?php echo ossn_print('waiver:col:email'); ?></th>
                    <th><?php echo ossn_print('waiver:col:phone'); ?></th>
                    <th><?php echo ossn_print('waiver:col:signature'); ?></th>
                    <th><?php echo ossn_print('waiver:col:ip'); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($waivers as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row->signed_at, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row->full_name, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row->email, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row->phone, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><em><?php echo htmlspecialchars($row->typed_signature, ENT_QUOTES, 'UTF-8'); ?></em></td>
                    <td><?php echo htmlspecialchars($row->ip_address, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="ossn-waiver-admin-empty">
        <p><?php echo ossn_print('waiver:admin:no_signatures'); ?></p>
    </div>
    <?php endif; ?>

<?php elseif ($view === 'edit'): ?>

    <div class="ossn-waiver-admin-edit-form">
        <h4><?php echo ossn_print('waiver:admin:edit_text:heading'); ?></h4>
        <form method="post" action="<?php echo htmlspecialchars($update_action, ENT_QUOTES, 'UTF-8'); ?>"
              enctype="multipart/form-data">
            <textarea name="waiver_text" rows="20" class="ossn-waiver-admin-textarea"><?php echo htmlspecialchars($waiver_text, ENT_QUOTES, 'UTF-8'); ?></textarea>
            <br/>
            <button type="submit" class="ossn-button ossn-button-submit">
                <?php echo ossn_print('waiver:admin:save_text'); ?>
            </button>
        </form>
    </div>

<?php endif; ?>

<script>
function ossn_waiver_copy_link() {
    var el = document.getElementById('ossn-waiver-public-link');
    el.select();
    el.setSelectionRange(0, 99999);
    try {
        navigator.clipboard.writeText(el.value).then(function() {
            alert('<?php echo ossn_print('waiver:admin:link_copied'); ?>');
        }).catch(function() {
            document.execCommand('copy');
            alert('<?php echo ossn_print('waiver:admin:link_copied'); ?>');
        });
    } catch(e) {
        document.execCommand('copy');
        alert('<?php echo ossn_print('waiver:admin:link_copied'); ?>');
    }
}
</script>

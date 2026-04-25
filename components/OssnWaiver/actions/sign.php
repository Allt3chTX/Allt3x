<?php
/**
 * Action: waiver/sign
 * Processes a public waiver form submission. No login required.
 */

$full_name        = trim(input('full_name'));
$email            = trim(input('email'));
$phone            = trim(input('phone'));
$typed_signature  = trim(input('typed_signature'));
$agree            = input('agree');

// Validate required fields
if (empty($full_name)) {
    ossn_trigger_message(ossn_print('waiver:error:name_required'), 'error');
    redirect(ossn_site_url('waiver/sign'));
    return;
}

if (empty($typed_signature)) {
    ossn_trigger_message(ossn_print('waiver:error:signature_required'), 'error');
    redirect(ossn_site_url('waiver/sign'));
    return;
}

if ($agree != '1') {
    ossn_trigger_message(ossn_print('waiver:error:agree_required'), 'error');
    redirect(ossn_site_url('waiver/sign'));
    return;
}

// Sanitize
$full_name       = substr(strip_tags($full_name), 0, 255);
$email           = substr(filter_var($email, FILTER_SANITIZE_EMAIL), 0, 255);
$phone           = substr(preg_replace('/[^0-9+\-\(\)\s\.]/', '', $phone), 0, 50);
$typed_signature = substr(strip_tags($typed_signature), 0, 255);

// Validate email format if provided
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    ossn_trigger_message(ossn_print('waiver:error:invalid_email'), 'error');
    redirect(ossn_site_url('waiver/sign'));
    return;
}

// Collect metadata
$ip_address = '';
if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip_address = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
} elseif (!empty($_SERVER['REMOTE_ADDR'])) {
    $ip_address = $_SERVER['REMOTE_ADDR'];
}
$ip_address = substr(trim($ip_address), 0, 45);
$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 500) : '';

// Save waiver
$waiver = new OssnWaiver();
$saved  = $waiver->saveWaiver(array(
    'full_name'       => $full_name,
    'email'           => $email,
    'phone'           => $phone,
    'typed_signature' => $typed_signature,
    'ip_address'      => $ip_address,
    'user_agent'      => $user_agent,
    'waiver_version'  => '1.0',
));

if ($saved) {
    redirect(ossn_site_url('waiver/success'));
} else {
    ossn_trigger_message(ossn_print('waiver:error:save_failed'), 'error');
    redirect(ossn_site_url('waiver/sign'));
}

<?php
/**
 * Allt3x Hold Harmless Waiver System
 *
 * Provides a public-facing waiver signing page shareable via text/SMS,
 * plus an admin panel to view all signatures and customize waiver text.
 */
define('__OSSN_WAIVER__', ossn_route()->com . 'OssnWaiver/');
require_once __OSSN_WAIVER__ . 'classes/OssnWaiver.php';

function ossn_waiver_init() {
    ossn_extend_view('css/ossn.default', 'css/waiver');

    // Public page - no login required
    ossn_register_page('waiver', 'ossn_waiver_pagehandler');

    // Actions
    ossn_register_action('waiver/sign', __OSSN_WAIVER__ . 'actions/sign.php');

    // Admin panel
    ossn_register_com_panel('OssnWaiver', 'settings');
    if (ossn_isAdminLoggedin()) {
        ossn_register_action('waiver/admin/update_text', __OSSN_WAIVER__ . 'actions/admin/update_text.php');
    }

    // Ensure DB table exists
    $waiver = new OssnWaiver();
    $waiver->createTable();
}

function ossn_waiver_pagehandler($pages) {
    $page = isset($pages[0]) ? $pages[0] : 'sign';

    switch ($page) {
        case 'sign':
            $body     = ossn_plugin_view('waiver/sign');
            $contents = array('content' => $body);
            $content  = ossn_set_page_layout('contents', $contents);
            echo ossn_view_page(ossn_print('waiver:sign:title'), $content);
            break;

        case 'success':
            $body     = ossn_plugin_view('waiver/success');
            $contents = array('content' => $body);
            $content  = ossn_set_page_layout('contents', $contents);
            echo ossn_view_page(ossn_print('waiver:success:title'), $content);
            break;

        default:
            redirect(ossn_site_url('waiver/sign'));
    }
}

ossn_register_callback('ossn', 'init', 'ossn_waiver_init');

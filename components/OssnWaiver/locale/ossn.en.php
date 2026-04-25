<?php
ossn_register_languages('en', array(
    // Page titles
    'waiver:sign:title'    => 'Sign Waiver',
    'waiver:success:title' => 'Waiver Signed',

    // Sign page
    'waiver:sign:heading'  => 'Hold Harmless Waiver',
    'waiver:sign:intro'    => 'Please read the waiver below carefully, then complete the form to sign.',
    'waiver:sign:submit'   => 'Sign Waiver',

    // Form fields
    'waiver:field:full_name'             => 'Full Name',
    'waiver:field:full_name:placeholder' => 'Enter your full legal name',
    'waiver:field:email'                 => 'Email Address (optional)',
    'waiver:field:email:placeholder'     => 'your@email.com',
    'waiver:field:phone'                 => 'Phone Number (optional)',
    'waiver:field:phone:placeholder'     => '555-555-5555',
    'waiver:field:agree'                 => 'I have read, understand, and voluntarily agree to the Hold Harmless Waiver above.',
    'waiver:field:signature'             => 'Digital Signature',
    'waiver:field:signature:placeholder' => 'Type your full name exactly as written above',
    'waiver:field:signature:help'        => 'Typing your name constitutes your legal electronic signature.',

    // Success page
    'waiver:success:heading' => 'Thank You!',
    'waiver:success:message' => 'Your waiver has been signed and recorded. You may now close this page.',

    // Admin nav
    'waiver:admin:nav:signatures' => 'Signatures',
    'waiver:admin:nav:edit_text'  => 'Edit Waiver Text',

    // Admin panel
    'waiver:admin:public_link'       => 'Public Waiver Link (share via text/SMS)',
    'waiver:admin:copy_link'         => 'Copy Link',
    'waiver:admin:public_link:help'  => 'Send this link to participants so they can sign the waiver from any device.',
    'waiver:admin:link_copied'       => 'Link copied to clipboard!',
    'waiver:admin:no_signatures'     => 'No waivers have been signed yet.',
    'waiver:admin:edit_text:heading' => 'Customize Waiver Text',
    'waiver:admin:save_text'         => 'Save Waiver Text',
    'waiver:admin:text_saved'        => 'Waiver text saved successfully.',

    // Table columns
    'waiver:col:date'      => 'Date & Time',
    'waiver:col:name'      => 'Full Name',
    'waiver:col:email'     => 'Email',
    'waiver:col:phone'     => 'Phone',
    'waiver:col:signature' => 'Typed Signature',
    'waiver:col:ip'        => 'IP Address',

    // Errors
    'waiver:error:name_required'      => 'Please enter your full name.',
    'waiver:error:signature_required' => 'Please type your full name as your signature.',
    'waiver:error:agree_required'     => 'You must read and agree to the waiver before signing.',
    'waiver:error:invalid_email'      => 'Please enter a valid email address.',
    'waiver:error:save_failed'        => 'An error occurred. Please try again.',
    'waiver:error:text_empty'         => 'Waiver text cannot be empty.',
));

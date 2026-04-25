<?php
/**
 * OssnWaiver - Database operations for the waiver signing system.
 */
class OssnWaiver extends OssnDatabase {

    const TABLE = 'ossn_waivers';

    /**
     * Create the waivers table if it does not exist.
     */
    public function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS `" . self::TABLE . "` (
            `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `full_name`        VARCHAR(255) NOT NULL,
            `email`            VARCHAR(255) NOT NULL DEFAULT '',
            `phone`            VARCHAR(50)  NOT NULL DEFAULT '',
            `typed_signature`  VARCHAR(255) NOT NULL,
            `ip_address`       VARCHAR(45)  NOT NULL DEFAULT '',
            `user_agent`       TEXT,
            `signed_at`        DATETIME     NOT NULL,
            `waiver_version`   VARCHAR(50)  NOT NULL DEFAULT '1.0',
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        $this->statement($sql);
        return $this->execute();
    }

    /**
     * Save a signed waiver record.
     *
     * @param array $data Keys: full_name, email, phone, typed_signature, ip_address, user_agent, waiver_version
     * @return bool
     */
    public function saveWaiver(array $data) {
        return $this->insert(array(
            'into'   => self::TABLE,
            'names'  => array('full_name', 'email', 'phone', 'typed_signature', 'ip_address', 'user_agent', 'signed_at', 'waiver_version'),
            'values' => array(
                $data['full_name'],
                $data['email'],
                $data['phone'],
                $data['typed_signature'],
                $data['ip_address'],
                $data['user_agent'],
                date('Y-m-d H:i:s'),
                isset($data['waiver_version']) ? $data['waiver_version'] : '1.0',
            ),
        ));
    }

    /**
     * Get all signed waivers, newest first.
     *
     * @param int $limit
     * @param int $offset
     * @return array|false
     */
    public function getAllWaivers($limit = 50, $offset = 0) {
        $limit  = (int) $limit;
        $offset = (int) $offset;
        $this->statement("SELECT * FROM `" . self::TABLE . "` ORDER BY signed_at DESC LIMIT {$limit} OFFSET {$offset}");
        if ($this->execute()) {
            return $this->fetch(true);
        }
        return false;
    }

    /**
     * Count total signed waivers.
     *
     * @return int
     */
    public function countWaivers() {
        $this->statement("SELECT COUNT(*) as total FROM `" . self::TABLE . "`");
        if ($this->execute()) {
            $row = $this->fetch();
            return ($row && isset($row->total)) ? (int) $row->total : 0;
        }
        return 0;
    }

    /**
     * Get the waiver text from component settings, or return the default.
     *
     * @return string
     */
    public static function getWaiverText() {
        $component = new OssnComponents();
        $settings  = $component->getSettings('OssnWaiver');
        if ($settings && isset($settings->waiver_text) && !empty($settings->waiver_text)) {
            return $settings->waiver_text;
        }
        return self::defaultWaiverText();
    }

    /**
     * Default hold harmless waiver text.
     *
     * @return string
     */
    public static function defaultWaiverText() {
        $site = ossn_site_settings('site_name');
        return "HOLD HARMLESS AGREEMENT AND LIABILITY WAIVER\n\n"
            . "By signing below, I (the \"Participant\") voluntarily agree to the following terms:\n\n"
            . "1. ASSUMPTION OF RISK. I understand that participation in activities organized by or associated with {$site} involves certain inherent risks, including but not limited to physical injury, property damage, or other harm. I voluntarily assume all such risks.\n\n"
            . "2. RELEASE OF LIABILITY. I hereby release, waive, discharge, and hold harmless {$site}, its owners, officers, employees, volunteers, and agents (collectively, the \"Released Parties\") from any and all liability, claims, demands, actions, or causes of action whatsoever arising out of or related to any loss, damage, or injury, including death, that may be sustained by me in connection with my participation.\n\n"
            . "3. INDEMNIFICATION. I agree to indemnify and hold harmless the Released Parties from any loss, liability, damage, or cost they may incur due to my participation, whether caused by negligence or otherwise.\n\n"
            . "4. MEDICAL AUTHORIZATION. I authorize the Released Parties to obtain emergency medical treatment on my behalf if necessary.\n\n"
            . "5. GOVERNING LAW. This agreement shall be governed by applicable state and federal laws.\n\n"
            . "6. SEVERABILITY. If any provision of this agreement is found to be unenforceable, the remaining provisions shall continue in full force and effect.\n\n"
            . "I have read this agreement, understand its terms, and sign it voluntarily.";
    }
}

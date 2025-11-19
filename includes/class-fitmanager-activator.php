<?php

class FitManager_Activator {

    public static function activate() {
        global $wpdb;
        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

        $charset_collate = $wpdb->get_charset_collate();

        // Table for program requests
        $table_requests = $wpdb->prefix . 'fitmanager_requests';
        $sql_requests = "CREATE TABLE $table_requests (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) UNSIGNED NOT NULL,
            name tinytext NOT NULL,
            email varchar(100) NOT NULL,
            city tinytext NOT NULL,
            fitness_level varchar(50) NOT NULL,
            training_days tinyint(1) NOT NULL,
            program_type varchar(100) NOT NULL,
            duration varchar(20) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            price int(11),
            card_number varchar(20),
            request_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
            PRIMARY KEY  (id),
            KEY user_id (user_id)
        ) $charset_collate;";
        dbDelta( $sql_requests );

        // Table for complementary user info
        $table_complementary = $wpdb->prefix . 'fitmanager_users_complementary';
        $sql_complementary = "CREATE TABLE $table_complementary (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) UNSIGNED NOT NULL,
            age tinyint(3),
            height float,
            weight float,
            blood_type varchar(5),
            supplementation text,
            arm_circumference float,
            chest_circumference float,
            hip_circumference float,
            thigh_circumference float,
            waist_circumference float,
            photo_front_url varchar(255),
            photo_side_url varchar(255),
            photo_back_url varchar(255),
            photo_upload_date datetime,
            PRIMARY KEY  (id),
            UNIQUE KEY user_id (user_id)
        ) $charset_collate;";
        dbDelta( $sql_complementary );

        flush_rewrite_rules();
    }
}

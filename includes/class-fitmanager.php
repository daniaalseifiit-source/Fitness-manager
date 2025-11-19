<?php

class FitManager {

    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        if ( defined( 'FITMANAGER_VERSION' ) ) {
            $this->version = FITMANAGER_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'fitmanager';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies() {
        require_once FITMANAGER_PLUGIN_DIR . 'includes/class-fitmanager-loader.php';
        require_once FITMANAGER_PLUGIN_DIR . 'admin/class-fitmanager-admin.php';
        require_once FITMANAGER_PLUGIN_DIR . 'public/class-fitmanager-public.php';

        $this->loader = new FitManager_Loader();
    }

    private function set_locale() {
        // Implementation for localization will be added here.
    }

    private function define_admin_hooks() {
        $plugin_admin = new FitManager_Admin( $this->get_plugin_name(), $this->get_version() );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
    }

    private function define_public_hooks() {
        $plugin_public = new FitManager_Public( $this->get_plugin_name(), $this->get_version() );
        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
    }

    public function run() {
        $this->loader->run();
    }

    public function get_plugin_name() {
        return $this->plugin_name;
    }

    public function get_loader() {
        return $this->loader;
    }

    public function get_version() {
        return $this->version;
    }
}

<?php
/*
Plugin Name: Secure Client Portal
Description: A plugin for secure file sharing and management on a WordPress subdomain.
Version: 1.0
Author: Your Name
*/

defined('ABSPATH') || exit;

class SecureClientPortal {

    public function __construct() {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
        $this->enqueue_assets();
    }

    private function define_constants() {
        define('SCP_PATH', plugin_dir_path(__FILE__));
        define('SCP_URL', plugin_dir_url(__FILE__));
    }

    private function includes() {
        require_once SCP_PATH . 'includes/class-authentication.php';
        require_once SCP_PATH . 'includes/class-file-manager.php';
        require_once SCP_PATH . 'includes/class-chunked-upload.php';
        require_once SCP_PATH . 'includes/functions.php';
    }

    private function init_hooks() {
        // add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_shortcode('scp_login', array('SCP_Authentication', 'login_form'));
        add_shortcode('scp_register', array('SCP_Authentication', 'register_form'));
        add_shortcode('scp_chunked_upload', array('SCP_ChunkedUpload', 'upload_form'));
        add_shortcode('scp_file_manager', array('SCP_FileManager', 'display_file_manager'));
    }

    public function enqueue_assets() {
        wp_enqueue_style('scp-style', SCP_URL . 'assets/css/style.css');
        wp_enqueue_script('scp-scripts', SCP_URL . 'assets/js/scripts.js', array('jquery'), false, true);
        wp_localize_script('scp-scripts', 'ajaxurl', admin_url('admin-ajax.php'));

         // Enqueue DataTables library
    wp_enqueue_style('datatables-css', 'https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css');
    wp_enqueue_script('datatables-js', 'https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js', array('jquery'), null, true);
    }
}

new SecureClientPortal();

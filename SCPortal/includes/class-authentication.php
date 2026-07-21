<?php

class SCP_Authentication {

    public static function login_form() {

        // if (is_user_logged_in()) {
        //     wp_redirect(home_url('/file-manager')); // Replace with the actual file manager page URL if different
        //     exit;
        // }

        ob_start();
        ?>
        <div class="scp-auth-form">
            <h2>Sign In</h2>
            <form id="scp-login-form" method="post">
                <label for="username">Username</label>
                <input type="text" name="username" required>
                <label for="password">Password</label>
                <input type="password" name="password" required>
                <button type="submit" name="scp_login_submit">Login</button>
            </form>
            <p class="btm-text">Don't have an account? <a href="<?php echo esc_url(site_url('/register')); ?>">Register here</a>.</p>

            <?php self::handle_login(); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    private static function handle_login() {
        if (isset($_POST['scp_login_submit'])) {
            $creds = array(
                'user_login' => sanitize_text_field($_POST['username']),
                'user_password' => $_POST['password'],
                'remember' => true,
            );
            $user = wp_signon($creds, false);

            if (is_wp_error($user)) {
                echo '<p class="scp-error">Login failed. Please try again.</p>';
            } else {
                wp_redirect(home_url('/file-manager'));
                exit;
            }
        }
    }

    public static function register_form() {

        // if (is_user_logged_in()) {
        //     wp_redirect(home_url('/file-manager')); // Replace with the actual file manager page URL if different
        //     exit;
        // }

        ob_start();
        ?>
        <div class="scp-auth-form">
            <h2>Register</h2>
            <form id="scp-register-form" method="post">
                <label for="username">Username</label>
                <input type="text" name="username" required>
                <label for="email">Email</label>
                <input type="email" name="email" required>
                <label for="password">Password</label>
                <input type="password" name="password" required>
                <button type="submit" name="scp_register_submit">Register</button>
            </form>
            <p class="btm-text">Already have an account? <a href="<?php echo esc_url(site_url('/login')); ?>">Log in here</a>.</p>
            <?php self::handle_registration(); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    private static function handle_registration() {
        if (isset($_POST['scp_register_submit'])) {
            $userdata = array(
                'user_login' => sanitize_text_field($_POST['username']),
                'user_email' => sanitize_email($_POST['email']),
                'user_pass' => $_POST['password'],
                'role' => 'subscriber',
            );
            $user_id = wp_insert_user($userdata);

            if (is_wp_error($user_id)) {
                echo '<p class="scp-error">Registration failed: ' . $user_id->get_error_message() . '</p>';
            } else {
                echo '<p class="scp-success">Registration successful! You can now log in.</p>';
            }
        }
    }
}

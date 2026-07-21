<?php

class SCP_FileManager {

    public static function display_file_manager() {
        if (!is_user_logged_in()) {
            return '<p>Please <a href="' . esc_url(site_url('/login')) . '">log in</a> to access the file manager.</p>';
        }

        $user_id = get_current_user_id();
        
        // If user is an administrator, retrieve all files
        $user_files = current_user_can('administrator') ? self::get_all_user_files() : scp_get_user_files($user_id);

        // Handle file deletion
        if (isset($_GET['delete_file'])) {
            $file_name = sanitize_file_name($_GET['delete_file']);
            
            // Set file path based on whether the user is an admin or a regular user
            $file_path = current_user_can('administrator') 
                ? self::get_file_path_by_admin($file_name) 
                : wp_upload_dir()['basedir'] . '/user_uploads/' . $user_id . '/' . $file_name;

            if ($file_path && file_exists($file_path)) {
                unlink($file_path);
                echo "<p>File '{$file_name}' has been deleted.</p>";
            } else {
                echo "<p>File '{$file_name}' could not be found.</p>";
            }
        }

        ob_start();
        ?>

        <p class="alignn spc-wd"><a href="<?php echo esc_url(wp_logout_url(site_url('/login'))); ?>" class="logout-button">Logout</a></p>

        <p class="rit-algn spc-wd"><a href="<?php echo esc_url(site_url('/upload')); ?>" class="view-blk">Go to Upload Page</a></p> 

        <div id="fileUploads">
            <h2 class="usr-fils"><?php echo current_user_can('administrator') ? 'All User Files' : 'Your Uploaded Files'; ?></h2>
			
            <table id="fileTable" class="display">
                <thead>
                    <tr>
                        <th>File Name</th>
                        <?php if (current_user_can('administrator')): ?>
                            <th>User</th>
                        <?php endif; ?>
                        <th>Download</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($user_files)): ?>
                        <tr><td colspan="<?php echo current_user_can('administrator') ? '4' : '3'; ?>">No files available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($user_files as $file): ?>
                            <tr>
                                <td><?php echo esc_html($file['name']); ?></td>
                                <?php if (current_user_can('administrator')): ?>
                                    <td><?php echo esc_html($file['user']); ?></td>
                                <?php endif; ?>
                                <td class="cntr-mgr"><a href="<?php echo esc_url($file['url']); ?>" download class="mgr-btns">Download</a></td>
                                <td class="cntr-mgr"><a href="?delete_file=<?php echo urlencode($file['name']); ?>" class="mgr-btns">Delete</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <script>
            jQuery(document).ready(function($) {
                $('#fileTable').DataTable();
            });
        </script>
        <?php
        return ob_get_clean();
    }
    
    // Helper function to retrieve all files across users for admin view
    private static function get_all_user_files() {
        $upload_dir = wp_upload_dir();
        $base_dir = $upload_dir['basedir'] . '/user_uploads/';
        $all_files = array();

        // Loop through each user's directory
        foreach (scandir($base_dir) as $user_folder) {
            if ($user_folder === '.' || $user_folder === '..') continue;

            $user_id = intval($user_folder);
            if (!$user_id) continue;

            $user_files = scp_get_user_files($user_id);
            $user_data = get_userdata($user_id);

            // Append user files with user info
            foreach ($user_files as $file) {
                $file['user'] = $user_data ? $user_data->user_login : 'Unknown User';
                $all_files[] = $file;
            }
        }

        return $all_files;
    }
    
    // Helper function to get file path by admin
    private static function get_file_path_by_admin($file_name) {
        $upload_dir = wp_upload_dir();
        $base_dir = $upload_dir['basedir'] . '/user_uploads/';
        
        foreach (scandir($base_dir) as $user_folder) {
            if ($user_folder === '.' || $user_folder === '..') continue;
            
            $user_dir = $base_dir . $user_folder;
            $file_path = $user_dir . '/' . $file_name;
            
            if (file_exists($file_path)) {
                return $file_path;
            }
        }
        
        return null;
    }
}

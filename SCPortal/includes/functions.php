<?php

function scp_chunked_upload() {
    $user_id = get_current_user_id();
    if (!$user_id) wp_send_json_error('Not logged in', 403);
    
    $upload_dir = wp_upload_dir();
    $user_dir = $upload_dir['basedir'] . '/user_uploads/' . $user_id;

    if (!file_exists($user_dir)) wp_mkdir_p($user_dir);

    $fileName = sanitize_file_name($_POST['fileName']);
    $chunkIndex = intval($_POST['chunk']);
    $totalChunks = intval($_POST['totalChunks']);

    $chunk_path = "{$user_dir}/{$fileName}.chunk{$chunkIndex}";

    move_uploaded_file($_FILES['file']['tmp_name'], $chunk_path);

    if ($chunkIndex + 1 == $totalChunks) {
        $final_path = "{$user_dir}/{$fileName}";
        $out = fopen($final_path, "wb");

        for ($i = 0; $i < $totalChunks; $i++) {
            $in = fopen("{$user_dir}/{$fileName}.chunk{$i}", "rb");
            while ($buffer = fread($in, 4096)) fwrite($out, $buffer);
            fclose($in);
            unlink("{$user_dir}/{$fileName}.chunk{$i}");
        }
        fclose($out);
    }

    wp_send_json_success("Chunk {$chunkIndex} uploaded successfully.");
}
add_action('wp_ajax_scp_chunked_upload', 'scp_chunked_upload');
add_action('wp_ajax_nopriv_scp_chunked_upload', 'scp_chunked_upload');

function scp_get_user_files($user_id) {
    // Get the upload directory for the current user
    $upload_dir = wp_upload_dir();
    $user_dir = $upload_dir['basedir'] . '/user_uploads/' . $user_id;

    // Ensure the directory exists
    if (!file_exists($user_dir)) {
        return array(); // Return an empty array if the directory doesn't exist
    }

    // Scan for files in the user's directory
    $files = scandir($user_dir);
    $file_list = array();

    // Loop through each file in the directory
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue; // Skip system directories
        }

        // Get the file's URL
        $file_url = $upload_dir['baseurl'] . '/user_uploads/' . $user_id . '/' . $file;

        // Add file info to the list
        $file_list[] = array(
            'name' => $file,
            'url'  => $file_url,
        );
    }

    return $file_list;
}


/**
 * AJAX handler for canceling an ongoing upload.
 */
function scp_cancel_upload() {
    // Ensure the request is a POST and has the required 'filename' parameter
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['filename'])) {
        wp_send_json_error('Invalid request', 400);
    }

    // Retrieve the user ID and sanitize the filename
    $user_id = get_current_user_id();
    $filename = sanitize_file_name($_POST['filename']);

    // Define the user-specific upload directory
    $upload_dir = wp_upload_dir();
    $user_dir = $upload_dir['basedir'] . '/user_uploads/' . $user_id;

    // Pattern to match all chunks for the specified filename
    $chunk_pattern = "{$user_dir}/{$filename}.chunk*";

    // Find all chunks associated with this filename
    $chunk_files = glob($chunk_pattern);

    // Delete each chunk file
    foreach ($chunk_files as $chunk_file) {
        if (file_exists($chunk_file)) {
            unlink($chunk_file);
        }
    }

    wp_send_json_success("Upload canceled and all chunks deleted for {$filename}.");
}

// Register the AJAX action for logged-in users
add_action('wp_ajax_scp_cancel_upload', 'scp_cancel_upload');
add_action('wp_ajax_nopriv_scp_cancel_upload', 'scp_cancel_upload');


add_filter('show_admin_bar', 'custom_remove_admin_bar');
function custom_remove_admin_bar($show) {
   
        return false; // Hide the admin bar for all logged-out users
    

    // // Return the default behavior for admins or anyone else who is allowed
    // return $show;
}
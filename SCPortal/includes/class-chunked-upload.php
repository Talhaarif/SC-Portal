<?php

class SCP_ChunkedUpload {

    public static function upload_form() {


        if (!is_user_logged_in()) {
            // Redirect to login if the user is not logged in
            return '<p>Please <a href="' . esc_url(site_url('/login')) . '">log in</a> to access the file upload page.</p>';
        }

        ob_start();
        ?>
 
 <p class="alignn"><a href="<?php echo esc_url(wp_logout_url(site_url('/login'))); ?>" class="logout-button">Logout</a></p>

        <div id="uploadContainer">
<p class="rit-algn"><a href="<?php echo esc_url(site_url('/file-manager')); ?>" class="view-blk">View your Files</a></p>
            <h1 class="upld-head">Upload Large Files</h1>
            <div id="dropZone"><svg width="90px" height="90px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="#000000"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.956 6h.05a2.99 2.99 0 0 1 2.117.879 3.003 3.003 0 0 1 0 4.242 2.99 2.99 0 0 1-2.117.879h-1.995v-1h1.995a2.002 2.002 0 0 0 0-4h-.914l-.123-.857a2.49 2.49 0 0 0-2.126-2.122A2.478 2.478 0 0 0 6.23 5.5l-.333.762-.809-.189A2.49 2.49 0 0 0 4.523 6c-.662 0-1.297.263-1.764.732A2.503 2.503 0 0 0 4.523 11h2.494v1H4.523a3.486 3.486 0 0 1-2.628-1.16 3.502 3.502 0 0 1-.4-4.137A3.497 3.497 0 0 1 3.853 5.06c.486-.09.987-.077 1.468.041a3.486 3.486 0 0 1 3.657-2.06A3.479 3.479 0 0 1 11.956 6zm-1.663 3.853L8.979 8.54v5.436h-.994v-5.4L6.707 9.854 6 9.146 8.146 7h.708L11 9.146l-.707.707z"/></svg><span>Drag & Drop Files Here or Click to Upload</span></div>
            <input type="file" id="fileInput" multiple />
            <div id="fileUploads"></div>
        </div>
        <div id="cancelModal">
            <div id="cancelModalContent">
                <p>Are you sure you want to cancel this upload?</p>
                <button id="confirmCancel">Yes, Cancel</button>
                <button id="dismissCancel" onclick="hideCancelModal()">No, Continue</button>
            </div>
        </div>

        <script>
            // JavaScript for handling file uploads (as provided above)

                   </script>
        <?php
        return ob_get_clean();
    }
}

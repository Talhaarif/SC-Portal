document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const fileUploads = document.getElementById('fileUploads');
    const cancelModal = document.getElementById('cancelModal');
    let fileToCancel = null;

    let currentChunk = {};
    let uploadAborted = {};
    let uploadIds = {};

    // Set up drag-and-drop area
    dropZone.addEventListener('click', () => fileInput.click());
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        handleFilesSelection(e.dataTransfer.files);
    });
    fileInput.addEventListener('change', () => handleFilesSelection(fileInput.files));

    // Handle selected files
    function handleFilesSelection(files) {
        Array.from(files).forEach(file => {
            const uploadId = Date.now() + Math.random();
            uploadIds[file.name] = uploadId;
            currentChunk[uploadId] = 0;
            uploadAborted[uploadId] = false;

            // Create UI for each file
            const fileUploadContainer = document.createElement('div');
            fileUploadContainer.className = 'fileUploadContainer';
            fileUploadContainer.id = `upload-${uploadId}`;
            fileUploadContainer.innerHTML = `
                <span class="fileName">${file.name}</span>
                <button class="cancelButton" id="cancel-${uploadId}" onclick="showCancelModal(${uploadId})">X</button>
                <div class="progressContainer">
                    <div class="progressBar" id="progressBar-${uploadId}"></div>
                </div>
                <div class="progressText" id="progressText-${uploadId}"></div>
            `;
            fileUploads.appendChild(fileUploadContainer);

            uploadFile(file, uploadId);
        });
    }

    // Upload file in chunks
    async function uploadFile(file, uploadId) {
        const chunkSize = 2 * 1024 * 1024; // 2MB per chunk
        const totalChunks = Math.ceil(file.size / chunkSize);

        for (let chunk = currentChunk[uploadId]; chunk < totalChunks; chunk++) {
            if (uploadAborted[uploadId]) {
                await notifyBackendCancel(file.name);
                resetUpload(uploadId);
                return;
            }

            const start = chunk * chunkSize;
            const end = Math.min(start + chunkSize, file.size);
            const blob = file.slice(start, end);

            const formData = new FormData();
            formData.append('file', blob);
            formData.append('chunk', chunk);
            formData.append('totalChunks', totalChunks);
            formData.append('fileName', file.name);
            formData.append('uploadId', uploadId);

            await fetch(`${ajaxurl}?action=scp_chunked_upload`, {
                method: 'POST',
                body: formData,
            });

            const progress = ((chunk + 1) / totalChunks) * 100;
            document.getElementById(`progressBar-${uploadId}`).style.width = `${progress}%`;
            document.getElementById(`progressText-${uploadId}`).innerText = `Uploaded ${chunk + 1} of ${totalChunks} chunks (${progress.toFixed(2)}%)`;
            currentChunk[uploadId] = chunk + 1;
        }

        // Finalize upload display
        delete currentChunk[uploadId];
        delete uploadAborted[uploadId];
        document.getElementById(`progressText-${uploadId}`).innerText = 'Upload complete!';
        document.getElementById(`cancel-${uploadId}`).hidden = true
    }

    // Show cancel modal for an upload
    window.showCancelModal = function(uploadId) {
        fileToCancel = uploadId;
        cancelModal.style.display = 'flex';
    };

    // Hide cancel modal
    window.hideCancelModal = function() {
        cancelModal.style.display = 'none';
    };

    document.getElementById('confirmCancel').addEventListener('click', () => {
        if (fileToCancel !== null) {
            uploadAborted[fileToCancel] = true;
            hideCancelModal();
        }
    });

    // Notify backend to cancel upload
 async function notifyBackendCancel(filename) {
    const formData = new FormData();
    formData.append('action', 'scp_cancel_upload');
    formData.append('filename', filename);

    await fetch(ajaxurl, {
        method: 'POST',
        body: formData,
    });
}

    // Reset upload UI
    function resetUpload(uploadId) {
        const uploadElement = document.getElementById(`upload-${uploadId}`);
        if (uploadElement) {
            uploadElement.remove();
        }
    }
});

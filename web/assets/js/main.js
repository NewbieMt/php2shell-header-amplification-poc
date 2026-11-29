document.addEventListener('DOMContentLoaded', () => {
    // 1. Chuyển đổi giữa các Tab giao diện
    const navTabs = document.querySelectorAll('.nav-tab');
    const tabPanels = document.querySelectorAll('.tab-panel');

    navTabs.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            navTabs.forEach((b) => b.classList.remove('active'));
            tabPanels.forEach((panel) => panel.classList.remove('active'));

            btn.classList.add('active');
            const targetPanel = document.getElementById(targetId);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        });
    });

    // 2. Xử lý chọn tệp và kéo-thả (Drag & Drop) trong tab Upload
    const fileInput = document.getElementById('attachment-input');
    const dropzoneArea = document.getElementById('dropzone-area');
    const dropzoneFilename = document.getElementById('dropzone-filename');

    function updateSelectedFileDisplay(files) {
        if (files && files.length > 0) {
            const f = files[0];
            const sizeKB = (f.size / 1024).toFixed(2);
            dropzoneFilename.textContent = `Đã chọn: ${f.name} (${sizeKB} KB)`;
        } else {
            dropzoneFilename.textContent = 'Kéo thả tệp vào đây hoặc nhấp để chọn tệp';
        }
    }

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            updateSelectedFileDisplay(fileInput.files);
        });
    }

    if (dropzoneArea && fileInput) {
        ['dragenter', 'dragover'].forEach((evtName) => {
            dropzoneArea.addEventListener(evtName, (e) => {
                e.preventDefault();
                dropzoneArea.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach((evtName) => {
            dropzoneArea.addEventListener(evtName, (e) => {
                e.preventDefault();
                dropzoneArea.classList.remove('dragover');
            });
        });

        dropzoneArea.addEventListener('drop', (e) => {
            if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                updateSelectedFileDisplay(fileInput.files);
            }
        });
    }

    // 3. Tải tệp bằng AJAX qua api.php (vẫn giữ fallback form POST truyền thống ở index.php)
    const uploadForm = document.getElementById('upload-form');
    const uploadAlertBox = document.getElementById('upload-alert-box');
    const uploadedFilesTbody = document.getElementById('uploaded-files-tbody');

    if (uploadForm) {
        uploadForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(uploadForm);
            formData.append('action', 'upload');

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                const res = await response.json();

                if (uploadAlertBox) {
                    uploadAlertBox.innerHTML = `<div class="alert alert-${res.status}">${res.message}</div>`;
                }

                if (res.ok) {
                    uploadForm.reset();
                    updateSelectedFileDisplay(null);
                    if (res.files_html && uploadedFilesTbody) {
                        uploadedFilesTbody.innerHTML = res.files_html;
                    }
                    if (res.logs_html) {
                        const logsTbody = document.getElementById('logs-tbody');
                        if (logsTbody) logsTbody.innerHTML = res.logs_html;
                    }
                    if (typeof res.upload_count !== 'undefined') {
                        const upCount = document.getElementById('stat-upload-count');
                        if (upCount) upCount.textContent = res.upload_count;
                    }
                    if (typeof res.log_count !== 'undefined') {
                        const lgCount = document.getElementById('stat-log-count');
                        if (lgCount) lgCount.textContent = res.log_count;
                    }
                }
            } catch (err) {
                // Nếu fetch gặp sự cố, fallback sang submit form truyền thống
                uploadForm.submit();
            }
        });
    }

    // 4. Nút kiểm tra kết nối / Echo Payload (AJAX Ping)
    const btnPingTest = document.getElementById('btn-ping-test');
    const pingTarget = document.getElementById('ping-target');
    const pingResult = document.getElementById('ping-result');

    if (btnPingTest && pingResult) {
        btnPingTest.addEventListener('click', async () => {
            const payload = pingTarget ? pingTarget.value : '';
            pingResult.textContent = 'Đang gửi gói kiểm tra tới api.php...';

            try {
                const start = performance.now();
                const response = await fetch(`api.php?action=ping&payload=${encodeURIComponent(payload)}`);
                const data = await response.json();
                const elapsed = (performance.now() - start).toFixed(1);

                pingResult.textContent = JSON.stringify(
                    {
                        status: data.status,
                        latency_ms: `${elapsed} ms`,
                        echo: data.echo,
                        server_time: data.server_time,
                        session_id: data.session_id
                    },
                    null,
                    2
                );
            } catch (error) {
                pingResult.textContent = 'Lỗi khi kết nối tới api.php: ' + error.message;
            }
        });
    }

    // 5. Làm mới thông số máy chủ
    const btnRefreshSpecs = document.getElementById('btn-refresh-specs');
    if (btnRefreshSpecs) {
        btnRefreshSpecs.addEventListener('click', async () => {
            btnRefreshSpecs.textContent = 'Đang tải...';
            try {
                const response = await fetch('api.php?action=specs');
                const data = await response.json();
                if (data.ok && data.specs) {
                    const s = data.specs;
                    document.getElementById('spec-php-version').textContent = s.PHP_VERSION;
                    document.getElementById('spec-client-ip').textContent = s.CLIENT_IP;
                    document.getElementById('spec-server-software').textContent = s.SERVER_SOFTWARE;
                    document.getElementById('spec-memory-limit').textContent = s.MEMORY_LIMIT;
                    document.getElementById('spec-upload-max').textContent = s.UPLOAD_MAX_FILESIZE;
                    document.getElementById('spec-post-max').textContent = s.POST_MAX_SIZE;
                    document.getElementById('spec-upload-progress').textContent = s.UPLOAD_PROGRESS_STATUS;
                    document.getElementById('spec-session-id').textContent = s.SESSION_ID_SHORT;
                }
            } finally {
                btnRefreshSpecs.textContent = 'Làm mới thông số';
            }
        });
    }

    // 6. Lọc và xóa nhật ký hệ thống
    const logSearchInput = document.getElementById('log-search-input');
    const btnClearLogs = document.getElementById('btn-clear-logs');

    if (logSearchInput) {
        logSearchInput.addEventListener('input', () => {
            const keyword = logSearchInput.value.toLowerCase();
            const rows = document.querySelectorAll('#logs-tbody tr');
            rows.forEach((row) => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }

    if (btnClearLogs) {
        btnClearLogs.addEventListener('click', async () => {
            const formData = new FormData();
            formData.append('action', 'clear_logs');
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.ok) {
                const logsTbody = document.getElementById('logs-tbody');
                if (logsTbody) logsTbody.innerHTML = data.logs_html;
                const lgCount = document.getElementById('stat-log-count');
                if (lgCount) lgCount.textContent = data.log_count;
            }
        });
    }
});


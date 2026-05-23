$(document).ready(function() {
    // 1. Đổ dữ liệu vào Modal Sửa và xử lý Checkbox lớp học
    $('.edit-btn').click(function() {
        const data = $(this).data();
        
        $('#editHocVienId').val(data.id);
        $('#editHoTen').val(data.hoten);
        $('#editEmail').val(data.email);
        $('#editSdt').val(data.sdt);
        $('#editNgaySinh').val(data.ngaysinh);
        $('#editGioiTinh').val(data.gioitinh);
        
        // Reset và check các lớp học viên đang tham gia
        const classIds = data.classes ? data.classes.toString().split(',') : [];
        $('.edit-class-checkbox').prop('checked', false);
        classIds.forEach(id => {
            $(`#edit_lop_${id}`).prop('checked', true);
        });

        $('#editHocVienModal').modal('show');
    });

    // 2. Xử lý Import Excel bằng AJAX với Progress Bar
    $('#importHocVienForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const $progressBar = $('#importProgressBar');
        $('#importProgressContainer').removeClass('d-none');
        $(this).find('button[type="submit"]').prop('disabled', true);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhr: function() {
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        const percent = Math.round((evt.loaded / evt.total) * 100);
                        $progressBar.css('width', percent + '%').text(percent + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(res) {
                const type = res.status === 'success' ? 'success' : 'error';
                window.location.href = `${window.location.pathname}?${type}=${encodeURIComponent(res.message)}`;
            }
        });
    });

    // 3. Tự động ẩn thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});
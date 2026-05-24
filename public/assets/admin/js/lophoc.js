$(document).ready(function() {
    // Đổ dữ liệu vào Modal khi nhấn nút Sửa Lớp học
    $('.edit-btn').on('click', function() {
        const btn = $(this);
        // Điền các thông tin cơ bản
        $('#editLopHocId').val(btn.data('id'));
        $('#editTenLopHoc').val(btn.data('ten'));
        $('#editMota').val(btn.data('mota'));
        $('#editTrangThai').val(btn.data('status'));
        $('#editMonHoc').val(btn.data('monhoc'));
        $('#editGiangVien').val(btn.data('giaovien'));

        // Xử lý tick chọn danh sách học viên cũ (nếu có)
        const rawStudents = btn.data('students');
        const studentIds = rawStudents ? String(rawStudents).split(',') : [];
        $('.student-checkbox').prop('checked', false); // Reset checkboxes
        studentIds.forEach(id => {
            if(id && id.trim()) $(`#edit_hv_${id.trim()}`).prop('checked', true);
        });
    });

    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});
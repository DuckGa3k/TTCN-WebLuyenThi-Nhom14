$(document).ready(function() {
    $('.edit-btn').click(function() {
        const btn = $(this);
        $('#editMaLop').val(btn.data('id'));
        $('#editTenLop').val(btn.data('ten'));
        $('#editMaMonHoc').val(btn.data('monhoc'));
        $('#editGiangVien').val(btn.data('giaovien'));
        $('#editMoTa').val(btn.data('mota'));
        $('#editTrangThai').val(btn.data('status'));

        // Check danh sách học viên trong lớp
        const studentIds = btn.data('students') ? btn.data('students').toString().split(',') : [];
        $('.student-checkbox').prop('checked', false);
        studentIds.forEach(id => {
            $(`#hocvien_${id}`).prop('checked', true);
        });

        $('#editLopHocModal').modal('show');
    });

    // Tự động ẩn thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});
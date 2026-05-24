$(document).ready(function() {
    // 1. Đổ dữ liệu vào Modal khi nhấn nút Sửa
    $('.edit-btn').on('click', function() {
        const btn = $(this);
        $('#editChuyenDeId').val(btn.data('id'));
        $('#editTenChuyenDe').val(btn.data('ten'));
        $('#editMaMonHoc').val(btn.data('monhoc'));
    });

    // 2. Tự động ẩn thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});

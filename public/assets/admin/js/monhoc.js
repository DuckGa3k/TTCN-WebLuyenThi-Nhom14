$(document).ready(function() {
    $('.edit-btn').click(function() {
        const id = $(this).data('id');
        const ten = $(this).data('ten');

        $('#editMaMonHoc').val(id);
        $('#editTenMonHoc').val(ten);

        $('#editMonHocModal').modal('show');
    });
        // Tự động ẩn thông báo thành công sau 4 giây
        setTimeout(() => {
            $('.alert-success').fadeOut('slow');
        }, 4000);
        // Tự động ẩn thông báo lỗi sau 4 giây
        setTimeout(() => {
            $('.alert-danger').fadeOut('slow');
        }, 4000);
        // Tự động ẩn thông báo cảnh báo sau 4 giây
        setTimeout(() => {
            $('.alert-warning').fadeOut('slow');
        }, 4000);
});
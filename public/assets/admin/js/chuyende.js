document.addEventListener('DOMContentLoaded', function() {
    // Xử lý Modal Sửa Chuyên Đề
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const ten = this.dataset.ten;
            const monhoc = this.dataset.monhoc;

            document.getElementById('editChuyenDeId').value = id;
            document.getElementById('editTenChuyenDe').value = ten;
            document.getElementById('editMaMonHoc').value = monhoc;

            const modal = new bootstrap.Modal(document.getElementById('editChuyenDeModal'));
            modal.show();
    // Tự động ẩn thông báo thành công sau 4 giây
    setTimeout(() => {
        $('.alert-success').fadeOut('fast');
    }, 4000);
    // Tự động ẩn thông báo lỗi sau 4 giây
    setTimeout(() => {
        $('.alert-danger').fadeOut('fast');
    }, 4000);
    // Tự động ẩn thông báo cảnh báo sau 4 giây
    setTimeout(() => {
        $('.alert-warning').fadeOut('fast');
    }, 4000);
    //Xử lý modal thêm chuyên đề
    const addButton = document.getElementById('addChuyenDeBtn');
    addButton.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('addChuyenDeModal'));
        modal.show();
         // Tự động ẩn thông báo thành công sau 4 giây
    setTimeout(() => {
        $('.alert-success').fadeOut('fast');
    }, 4000);
    // Tự động ẩn thông báo lỗi sau 4 giây
    setTimeout(() => {
        $('.alert-danger').fadeOut('fast');
    }, 4000);
    // Tự động ẩn thông báo cảnh báo sau 4 giây
    setTimeout(() => {
        $('.alert-warning').fadeOut('fast');
    }, 4000);
    }
    );
    });
    });
    });
        

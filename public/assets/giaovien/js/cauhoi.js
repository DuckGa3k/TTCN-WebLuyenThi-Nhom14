// function saveData() {
//   // 1. Lấy nội dung dưới dạng HTML
//   const htmlContent = quill.root.innerHTML;
//   console.log("Dữ liệu HTML:", htmlContent);

//   // 2. Lấy nội dung dạng Delta (JSON) - khuyến khích dùng nếu xử lý phức tạp
//   const delta = quill.getContents();
//   console.log("Dữ liệu JSON:", delta);

// }

// const ndCauHoiPreview = document.getElementById("nd-cau-hoi-preview");
// function preview(){
//   const cauHoiContent = quill.root.innerHTML;
//   ndCauHoiPreview.innerHTML = cauHoiContent;
//   MathJax.typesetPromise([ndCauHoiPreview]);
// }

document.querySelectorAll('.btn-delete').forEach(button =>{
    button.addEventListener('click', function(){
        console.log(this);
        const maCauHoi = this.getAttribute('data-question-id');
        const modalBody = document.getElementById('deleteModalContent');
        modalBody.innerText = "Thầy/Cô có chắc chắn muốn xóa câu hỏi có mã " + maCauHoi + "?";

        // Hiển thị modal trắng trước
        const myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        myModal.show();
        const btnConfirmDelete = document.getElementById("btn-confirm-delete");
        btnConfirmDelete.dataset.id = maCauHoi;
    });
});
const btnConfirmDelete = document.getElementById("btn-confirm-delete");
if(btnConfirmDelete != null){
    btnConfirmDelete.addEventListener('click', function(){
        if(this.dataset.id == null){
            return;
        }
        fetch(WEB_ROOT + "/giaovien/cauhoi/xoacauhoi/" + this.dataset.id, {
            method:"POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_cau_hoi: this.dataset.id
            })
        })
        .then(response => response.json())
        .then(data=>{
            // console.log(data);
            //Hiển thị message bằng toast
            const toastEl = document.getElementById('xoaThanhCongToast');
            const toast = new bootstrap.Toast(toastEl);
            const toastBody = document.querySelector('#xoaThanhCongToast .toast-body');
            if(data.status){
                toastBody.innerHTML = `<i class="fas fa-check-circle me-2" style="color: #28a745;"></i>${data.message}`;
                toast.show();
                // load lại trang sau khi tắt toast 
                toastEl.addEventListener('hidden.bs.toast', function () {
                    location.reload();
                });
            }else{
                toastBody.innerHTML = `<i class="fa-solid fa-circle-exclamation me-2" style="color: red;"></i>${data.message}`;
                toast.show();
            }
        })
    })
}

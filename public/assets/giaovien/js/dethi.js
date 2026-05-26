document.querySelectorAll('.btn-delete').forEach(button =>{
    button.addEventListener('click', function(){
        console.log(this);
        const maDeThi = this.getAttribute('data-exams-id');
        const modalBody = document.getElementById('deleteModalContent');
        modalBody.innerText = "Thầy/Cô có chắc chắn muốn xóa đề thi có mã " + maDeThi + "?";

        // Hiển thị modal trắng trước
        const myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        myModal.show();
        const btnConfirmDelete = document.getElementById("btn-confirm-delete");
        btnConfirmDelete.dataset.id = maDeThi;
    });
});
const btnConfirmDelete = document.getElementById("btn-confirm-delete");
if(btnConfirmDelete != null){
    btnConfirmDelete.addEventListener('click', function(){
        if(this.dataset.id == null){
            return;
        }
        fetch(WEB_ROOT + "/giaovien/dethi/xoadethi/", {
            method:"POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_de_thi: this.dataset.id
            })
        })
        .then(response => response.json())
        .then(data=>{
            console.log(data);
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


document.querySelectorAll('.btn-copy').forEach(button =>{
    button.addEventListener('click', function(){
        console.log(this);
        const maDeThi = this.getAttribute('data-exams-id');
        const modalBody = document.getElementById('copyModalContent');
        modalBody.innerText = "Thầy/Cô có chắc chắn muốn tạo bản sao đề thi có mã " + maDeThi + "?";

        // Hiển thị modal trắng trước
        const myModal = new bootstrap.Modal(document.getElementById('copyModal'));
        myModal.show();
        const btnConfirmCopy = document.getElementById("btn-confirm-copy");
        btnConfirmCopy.dataset.id = maDeThi;
    });
});
const btnConfirmCopy = document.getElementById("btn-confirm-copy");
if(btnConfirmCopy != null){
    btnConfirmCopy.addEventListener('click', function(){
        if(this.dataset.id == null){
            return;
        }
        fetch(WEB_ROOT + "/giaovien/dethi/taobansao/", {
            method:"POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_de_thi: this.dataset.id
            })
        })
        .then(response => response.json())
        .then(data=>{
            console.log(data);
            //Hiển thị message bằng toast
            const toastEl = document.getElementById('taoBanSaoThanhCongToast');
            const toast = new bootstrap.Toast(toastEl);
            const toastBody = document.querySelector('#taoBanSaoThanhCongToast .toast-body');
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

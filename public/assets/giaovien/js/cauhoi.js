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


//Javascript xử lý ajax xem chi tiết câu hỏi
document.querySelectorAll('.btn-view-detail').forEach(button => {
    button.addEventListener('click', function() {
        // console.log(this);
        const maCauHoi = this.getAttribute('data-question-id');
        const modalBody = document.getElementById('modalContent');
        // console.log(WEB_ROOT);

        // Hiển thị modal trắng trước
        const myModal = new bootstrap.Modal(document.getElementById('detailModal'));
        myModal.show();

        // Gửi AJAX
        fetch(WEB_ROOT + "/giaovien/cauhoi/chitietcauhoi/" + maCauHoi)
          .then(response => response.json()) // Hoặc .json() tùy vào Controller trả về gì
          .then(data => {
            console.log(data);
            if(data.status == false){
                modalBody.innerHTML = data.error;
            }else{
                let hinhanh;
                if(data.Hinhanh === null || data.Hinhanh === ""){
                    hinhanh = `<div class="mb-1"><strong>Hình ảnh: </strong>Không có</div>`
                }else{
                    hinhanh = `<div class="d-flex flex-column mb-1">
                                    <strong>Hình ảnh: </strong>
                                    <hr><img class="img-fluid mx-auto" src='${WEB_ROOT}/${data.Hinhanh}'><hr>
                                </div>`;
                }
                let hinhanh_loigiai;
                let loigiai;
                if(data.Loigiai === null || data.Loigiai === ""){
                    loigiai = `Không có`
                }else{
                    loigiai = data.Loigiai;
                }
                if(data.HinhanhLoigiai === null || data.HinhanhLoigiai === ""){
                    hinhanh_loigiai = `<div class="mb-1"><strong>Hình ảnh lời giải: </strong>Không có</div>`
                }else{
                    hinhanh_loigiai = `<div class="d-flex flex-column mb-1">
                                        <strong>Hình ảnh lời giải: </strong>
                                        <hr><img class="img-fluid mx-auto" src='${WEB_ROOT}/${data.HinhanhLoigiai}'><hr>
                                    </div>`;
                }
                let luachon = "";
                switch(data.Dangcauhoi){
                    case "Trắc nghiệm":{
                        const labels = ['A', 'B', 'C', 'D'];
                        luachon = `<div class="d-flex flex-column"><strong>Lựa chọn: </strong>`;
                        for(let i = 0; i <=3 ; i++){
                            if(data.Luachon[i]['Ladapandung']){
                                luachon = luachon + `<p class="my-1 ms-3 text-success fw-bold">${labels[i]}. ${data.Luachon[i]['Noidung']}</p>`;
                            }else{
                                luachon = luachon + `<p class="my-1 ms-3">${labels[i]}. ${data.Luachon[i]['Noidung']}</p>`;
                            }
                        }
                        luachon = luachon + `</div>`; 
                        break;
                    }
                    case "Nhận định":{
                        luachon = `<div class="d-flex flex-column"><strong>Nhận định: </strong>`;
                        for(let i = 0; i < data.Luachon.length ; i++){
                            if(data.Luachon[i]['Ladapandung']){
                                luachon = luachon + `<p class="my-1 ms-3 text-success">${i+1}. ${data.Luachon[i]['Noidung']} (Đúng)</p>`;
                            }else{
                                luachon = luachon + `<p class="my-1 ms-3 text-danger">${i+1}. ${data.Luachon[i]['Noidung']} (Sai)</p>`;
                            }
                        }
                        luachon = luachon + `</div>`; 
                        break;
                    } 
                    case "Điền đáp án":{
                        luachon = `<p class="my-1 text-success">
                                    <strong>Đáp án: </strong> ${data.Luachon[0]['Noidung']}
                                    </p>`;
                        break;
                    } 
                }
                // console.log(hinhanh);
                modalBody.innerHTML = 
                `<div class="card shadow-sm mb-3" style="border-radius: 10px;">
                    <div class="card-body p-3">
                        <div class="mb-3">
                            <p class="mb-1">
                                <strong>Mã câu hỏi: </strong> ${data.Macauhoi}
                            </p>
                            <p class="mb-1" style="text-align: justify;">
                                <strong>Nội dung: </strong> ${data.Noidung}
                            </p>
                            ${hinhanh}
                            ${luachon}
                            ${hinhanh_loigiai}
                            <p class="mb-1" style="text-align: justify;">
                                <strong>Lời giải: </strong> ${loigiai}
                            </p>
                            <details>
                                <summary>Xem thêm thông tin</summary>
                                <p class="mb-1">
                                <strong>Môn học: </strong> ${data.Monhoc}
                                </p>
                                <p class="mb-1">
                                    <strong>Chuyên đề: </strong> ${data.Chuyende}
                                </p>
                                <p class="mb-1">
                                    <strong>Độ khó: </strong> ${data.Dokho}
                                </p>
                                <p class="mb-1">
                                    <strong>Dạng câu hỏi: </strong> ${data.Dangcauhoi}
                                </p>
                                
                                <p class="mb-1">
                                    <strong>Trạng thái: </strong><span></span> ${data.Trangthai}
                                </p>
                                <p class="mb-1">
                                    <strong>Giáo viên biên soạn:</strong> ${data.Giaovienbiensoan}
                                </p>
                            </details>
                            
                        </div>
                    </div>
                </div>`;
                MathJax.typesetPromise([modalBody]);
            }
              // Đổ dữ liệu vào vùng chứa trong Modal
            //   modalBody.innerHTML = "<p>Mã câu hỏi: " + data;
            
          })
          .catch(error => {
              modalBody.innerHTML = '<p class="text-danger">Có lỗi xảy ra khi tải dữ liệu.</p>';
              console.error('Error:', error);
          });
    });
});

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

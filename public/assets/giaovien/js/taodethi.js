//#region Xử lý logic hiển thị checkbox lớp học theo môn học và hiển thị các chuyên đề theo môn học trong bộ lọc
const selectMonHoc = document.getElementById('select-mon-hoc');
let htmlChuyenDe = "";
if(selectMonHoc != null){
    selectMonHoc.addEventListener('change', function(){
        const maMonHoc = selectMonHoc.value;
        const btnSelectLopHoc = document.getElementById('btn-select-lop-hoc');
        const btnOpenModalChonCauHoi = document.getElementById('btn-open-modal-chon-cau-hoi');
        const btnThemCauHoiThuCong = document.getElementById('btn-them-cau-hoi-thu-cong');
        const dsCauHoiDeThiBody = document.getElementById('danh-sach-cau-hoi-de-thi');
        if(dsCauHoiDeThiBody != null){ 
            dsCauHoiDeThiBody.innerHTML = 
            `<div class="text-center py-5 text-muted" id="chua-co-cau-hoi-placeholder">
                <i class="fas fa-file-invoice fa-3x mb-3"></i>
                <p>Chưa có câu hỏi nào được chọn.</p>
            </div>`;
        }
        if(maMonHoc != ""){
            //Đổi màu nút Chọn lớp thành btn-primary sau khi môn học được chọn
            if(btnSelectLopHoc != null){
                btnSelectLopHoc.classList.remove("btn-secondary");
                btnSelectLopHoc.classList.add("btn-primary");
            }
            //Enabled nút Chọn từ ngân hàng sau khi môn học được chọn
            if(btnOpenModalChonCauHoi != null){
                btnOpenModalChonCauHoi.disabled = false;
            }
            //Enabled nút Thêm câu hỏi mới sau khi môn học được chọn
            if(btnThemCauHoiThuCong != null){
                btnThemCauHoiThuCong.disabled = false;
            }
        }else{
            if(btnSelectLopHoc != null){
                btnSelectLopHoc.classList.remove("btn-primary");
                btnSelectLopHoc.classList.add("btn-secondary");
            }
            if(btnOpenModalChonCauHoi != null){
                btnOpenModalChonCauHoi.disabled = true;
            }
            if(btnThemCauHoiThuCong != null){
                btnThemCauHoiThuCong.disabled = true;
            }
        }
        //DS lớp học
        fetch(WEB_ROOT + "/giaovien/dethi/layDSLopTheoMonHoc", {
            method: "POST", 
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_mon_hoc: maMonHoc
            })
        })
        .then(response=>response.json())
        .then(data=>{
            // console.log(data);
            const dsCheckBoxLopHoc = document.getElementById('ds-checkbox-lop-hoc');
            if(data.status){
                if(dsCheckBoxLopHoc != null){
                    let html = "";
                    const thong_tin_lop = data.thong_tin_lop;
                    for (const ma_lop in thong_tin_lop) {
                        let ten_lop = thong_tin_lop[ma_lop];
                        html += `<li><input class="form-check-input" name="lop[]" type="checkbox" value="${ma_lop}"> ${ten_lop}</li>`;
                    }
                    dsCheckBoxLopHoc.innerHTML = html;
                }
            }else{ //nếu ko chọn lớp thì xóa sạch lựa chọn
                if(dsCheckBoxLopHoc != null){
                    dsCheckBoxLopHoc.innerHTML = "<li>Thầy/Cô hãy chọn môn học để hệ thống hiển thị lớp phù hợp</li>";
                }
            }
        });
        //DS Chuyên đề
        fetch(WEB_ROOT + "/giaovien/dethi/layDSChuyenDeTheoMonHoc", {
            method: "POST", 
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                ma_mon_hoc: maMonHoc
            })
        })
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            const dsDropdownChuyenDe = document.getElementById('filter-chuyen-de');
            if(data.status){
                if(dsDropdownChuyenDe != null){
                    dsDropdownChuyenDe.disabled = false;
                    let html = `<option value="">-- Tất cả chuyên đề --</option>`;
                    const thong_tin_chuyen_de = data.thong_tin_chuyen_de;
                    for (const ma_chuyen_de in thong_tin_chuyen_de) {
                        let ten_chuyen_de = thong_tin_chuyen_de[ma_chuyen_de];
                        html += `<option value="${ma_chuyen_de}">${ten_chuyen_de}</option>`;
                    }
                    dsDropdownChuyenDe.innerHTML = html;
                    htmlChuyenDe = html;
                }
            }else{ //nếu ko chọn lớp thì xóa sạch lựa chọn
                if(dsDropdownChuyenDe != null){
                    dsDropdownChuyenDe.disabled = true;
                    dsDropdownChuyenDe.innerHTML = "<option value=''>Thầy/Cô hãy chọn môn học để hệ thống hiển thị chuyên đề phù hợp</option>";
                }
            }
        });
        //DS câu hỏi hiển thị ban đầu
        const soCauHoiTimDuoc = document.getElementById('resultCount');
        const filterMonHoc = document.querySelector('input[name*="monhoc"]');
        filterMonHoc.value = maMonHoc;
        const formLocCauHoi = document.getElementById('filter-cau-hoi-form');
        const formCauHoiData = formLocCauHoi!=null?new FormData(formLocCauHoi):null;
        if(formCauHoiData != null){
            fetch(WEB_ROOT + "/giaovien/dethi/layDSCauHoi", {
                method: "POST", 
                body: formCauHoiData
            })
            .then(response=>response.json())
            .then(data=>{
                // console.log(data);
                document.getElementById('table-cau-hoi-body').innerHTML = tableCauHoiHTML(data.cau_hoi_data);
                document.getElementById('my-pagination').innerHTML = paginationCauHoiHTML(1, data.pagination_info['so_trang']);
                paginationLogic(1);
                if(data.is_filterd && soCauHoiTimDuoc != null){
                    soCauHoiTimDuoc.innerHTML = `<strong>Đã tìm thấy ${data.so_cau_hoi} câu hỏi phù hợp với điều kiện!</strong>`;
                }
            });
        }
    });
}
function tableCauHoiHTML(cau_hoi){
    let tableCauHoi = '';
        for(const index in cau_hoi){
            const macauhoi = cau_hoi[index]['Macauhoi'];
            const noidung = cau_hoi[index]['Noidung'];
            const chuyende = cau_hoi[index]['Chuyende'];
            const dokho = cau_hoi[index]['Dokho'];
            const dangcauhoi = cau_hoi[index]['Dangcauhoi'];
            const giaovienbiensoan = cau_hoi[index]['Giaovienbiensoan'];
            tableCauHoi += 
            `<tr>
            <td scope="row"><input type="checkbox" class="checkbox-ma-cau-hoi" value=${macauhoi}></input></td>
            <td scope="row" class="text-truncate" style="max-width: 150px;">${noidung}</td>
            <td scope="row">${chuyende}</td>
            <td scope="row">${dokho}</td>
            <td scope="row">${dangcauhoi}</td>
            <td scope="row">${giaovienbiensoan}</td>
            <td scope="row"> 
                <div class="dropdown d-flex justify-content-center">
                <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li><button class="dropdown-item btn-view-detail" data-question-id="${cau_hoi[index]['Macauhoi']}">Xem chi tiết</button></li>
                </ul>
                </div>
            </td>
            </tr>`
        }
    return tableCauHoi;
}
//#endregion

//Khi bấm nút lọc, cập nhật danh sách câu hỏi với trang hiện tại vẫn là 1 và ko load lại trang
const btnFilterCauHoi = document.getElementById('btn-filter-cau-hoi');
if(btnFilterCauHoi != null){
    btnFilterCauHoi.addEventListener('click', function(e){
        e.preventDefault();
        const soCauHoiTimDuoc = document.getElementById('resultCount');
        const maMonHoc = selectMonHoc.value;
        const filterMonHoc = document.querySelector('input[name*="monhoc"]');
        filterMonHoc.value = maMonHoc;
        const formLocCauHoi = document.getElementById('filter-cau-hoi-form');
        const formCauHoiData = formLocCauHoi!=null?new FormData(formLocCauHoi):null;
        if(formCauHoiData != null){
            fetch(WEB_ROOT + "/giaovien/dethi/layDSCauHoi", {
                method: "POST", 
                body: formCauHoiData
            })
            .then(response=>response.json())
            .then(data=>{
                // console.log(data);
                document.getElementById('table-cau-hoi-body').innerHTML = tableCauHoiHTML(data.cau_hoi_data);
                document.getElementById('my-pagination').innerHTML = paginationCauHoiHTML(1, data.pagination_info['so_trang']);
                paginationLogic(1);
                if(data.is_filterd && soCauHoiTimDuoc != null){
                    soCauHoiTimDuoc.innerHTML = `<strong>Đã tìm thấy ${data.so_cau_hoi} câu hỏi phù hợp với điều kiện!</strong>`;
                }
            });
        }
    })
}

//#region Xử lý phân trang
function paginationCauHoiHTML(trang_hien_tai, so_trang){
    html = `<button onclick="xuLyPhanTrang(1)" class="pagination-arrow p-2 px-3 d-flex align-items-center 
            border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></button>`;
    if (trang_hien_tai <= 1){
        html += `<button class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
            rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></button>`;
    }else{
        html += `<button onclick="xuLyPhanTrang(${trang_hien_tai-1})" class="pagination-arrow p-2 px-3 d-flex align-items-center 
            border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></button>`;
    }
    for (let i = 1; i <= so_trang; i++) {
        html += `<button onclick="xuLyPhanTrang(${i})" class="pagination-item d-none p-1 px-3 
            border border-secondary rounded fs-4 text-dark text-decoration-none">${i}</button>`;
    }
    if (trang_hien_tai >= so_trang) {
        html += `<button class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
            rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></button>`;
    }else{
        html += `<button onclick="xuLyPhanTrang(${trang_hien_tai+1})" class="pagination-arrow p-2 px-3 d-flex align-items-center 
            border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></button>`;
    }
    html += `<button onclick="xuLyPhanTrang(${so_trang})" class="pagination-arrow p-2 px-3 d-flex align-items-center 
            border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></button>`;
    return html;
}
function xuLyPhanTrang(trang){
    const maMonHoc = selectMonHoc.value;
    const filterMonHoc = document.querySelector('input[name*="monhoc"]');
    filterMonHoc.value = maMonHoc;
    const formLocCauHoi = document.getElementById('filter-cau-hoi-form');
    const formCauHoiData = formLocCauHoi!=null?new FormData(formLocCauHoi):null;
    formCauHoiData.append("page", trang);
    if(formCauHoiData != null){
        fetch(WEB_ROOT + "/giaovien/dethi/layDSCauHoi", {
            method: "POST", 
            body: formCauHoiData
        })
        .then(response=>response.json())
        .then(data=>{
            // console.log(data);
            let trang_hien_tai = 1;
            if(data.pagination_info['trang_hien_tai'] != null){
                trang_hien_tai = data.pagination_info['trang_hien_tai'];
            }
            document.getElementById('table-cau-hoi-body').innerHTML = tableCauHoiHTML(data.cau_hoi_data);
            document.getElementById('my-pagination').innerHTML = paginationCauHoiHTML(parseInt(trang_hien_tai), data.pagination_info['so_trang']);
            paginationLogic(parseInt(trang_hien_tai));
        });
    }
}
//cần chạy lại logic phân trang sau mỗi lần chuyển trang hoặc tìm kiếm
function paginationLogic(trang_hien_tai){
    const paginationItems = document.getElementsByClassName("pagination-item");
    if(paginationItems.length > 0){
        // console.log(paginationItems[trang_hien_tai-1]); //index bắt đầu từ 0 nên phải trừ đi 1
        paginationItems[trang_hien_tai-1].classList.remove("border", "border-secondary");
        paginationItems[trang_hien_tai-1].classList.add("selected-pagination-item");

        const maxiumNumOfPaginationItem = paginationItems.length; //số trang tối đa

        if(trang_hien_tai <= 3){  //nếu người dùng chọn trang từ 1 đến 3
            for(let i = 1; i <= 5; i++){
                paginationItems[i-1].classList.remove("d-none");
                if(i == maxiumNumOfPaginationItem)
                    break;
            }
        }else if(trang_hien_tai >= maxiumNumOfPaginationItem - 2){ //nếu người dùng chọn trang cuối đến 2 trang trước trang cuối
            for(let i = maxiumNumOfPaginationItem - 1; i >= maxiumNumOfPaginationItem - 5; i--){
                paginationItems[i].classList.remove("d-none");
                if(i == 0)
                    break;
            }
        }
        else{
            //Hiển thị 2 Pagination item trước trang đang được chọn và trang đang đc chọn
            for(let i = trang_hien_tai-1; i >= trang_hien_tai - 3; i--){
                paginationItems[i].classList.remove("d-none");
            }
            //Hiện thị 2 Pagination item sau trang đang được chọn
            for(let i = trang_hien_tai; i <= trang_hien_tai + 1; i++){
                paginationItems[i].classList.remove("d-none");
            }
        }
    }
    
}
//#endregion

//Khi click checkbox ở table header danh sách câu hỏi
const checkAllCauHoi = document.getElementById('check-all-cau-hoi');
// console.log(checkAllCauHoi);
if(checkAllCauHoi != null){
    checkAllCauHoi.addEventListener('change', function(){
        const checkboxCauHoi = document.getElementsByClassName("checkbox-ma-cau-hoi");
        // console.log(checkboxCauHoi);
        if(checkAllCauHoi.checked){
            for(let i = 0; i < checkboxCauHoi.length; i++){
                checkboxCauHoi[i].checked = true;
            }
        }else{
            for(let i = 0; i < checkboxCauHoi.length; i++){
                checkboxCauHoi[i].checked = false;
            }
        }
    })
}

//#region Xử lý thêm câu hỏi từ ngân hàng câu hỏi và nhập thủ công vào danh sách câu hỏi đề thi 
//Xử lý logic thêm câu hỏi từ ngân hàng câu hỏi và danh sách câu hỏi trong đề, tái sử dụng logic lấy xem chi tiết câu hỏi
//Javascript xử lý ajax xem chi tiết câu hỏi
const btnXacNhanThem = document.getElementById('btn-xac-nhan-them');
const tempQuestionExamsID = 0;
let questionID = tempQuestionExamsID;
if(btnXacNhanThem != null){
    btnXacNhanThem.addEventListener('click', function(e){
        // Gửi AJAX 
        const dsCheckBoxCauHoi = document.getElementsByClassName('checkbox-ma-cau-hoi');
        // console.log(dsCheckBoxCauHoi);
        if(dsCheckBoxCauHoi != null){
            for(let i = 0; i < dsCheckBoxCauHoi.length; i++){
                if(dsCheckBoxCauHoi[i].checked){
                    layCauHoiVaThemVaoDSCauHoiDeThi(dsCheckBoxCauHoi[i].value)
                }
            }
        }
        console.log("cap nhat thu tu va tong so cau");
        setTimeout(() => {
            capNhatThuTu(); 
        }, 2000); //chờ 1 lúc để fetch dữ liệu xong mới cập nhật số thứ tự
    })
}
function layCauHoiVaThemVaoDSCauHoiDeThi(ma_cau_hoi){
    const dsCauHoiDeThiBody = document.getElementById('danh-sach-cau-hoi-de-thi');
    const chuaChonCauHoiPlaceholder = document.getElementById('chua-co-cau-hoi-placeholder');
    if(chuaChonCauHoiPlaceholder != null){ 
        dsCauHoiDeThiBody.innerHTML = "";
    }
    fetch(WEB_ROOT + "/giaovien/cauhoi/chitietcauhoi/" + ma_cau_hoi )
    .then(response => response.json()) // Hoặc .json() tùy vào Controller trả về gì
    .then(data => {
        // console.log(data);
        if(data.status == false){
            dsCauHoiDeThiBody.innerHTML += data.error;
        }else{
            let hinhanh;
            if(data.Hinhanh === null || data.Hinhanh === ""){
                hinhanh = "";
            }else{
                hinhanh = `<div class="d-flex flex-column mb-1">
                                <img class="img-fluid mx-auto" src='${WEB_ROOT}/${data.Hinhanh}'>
                            </div>`;
            }
            let hinhanh_loigiai;
            let loigiai;
            if(data.Loigiai === null || data.Loigiai === ""){
                loigiai = ""
            }else{
                loigiai = data.Loigiai;
            }
            if(data.HinhanhLoigiai === null || data.HinhanhLoigiai === ""){
                hinhanh_loigiai = "";
            }else{
                hinhanh_loigiai = `<div class="d-flex flex-column mb-1">
                                    <img class="img-fluid mx-auto" src='${WEB_ROOT}/${data.HinhanhLoigiai}'>
                                </div>`;
            }
            if(data.Dokho == "VD"){
                data.Dokho = "Vận dụng";
            }
            if(data.Dokho == "VDC"){
                data.Dokho = "Vận dụng cao";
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
                                <i class="fa-solid fa-key me-1"></i><strong>Đáp án: </strong> ${data.Luachon[0]['Noidung']}
                                </p>`;
                    break;
                } 
            }
            // console.log(hinhanh);
            //Sử dụng insertAdjacentHTML để giá trị các trường nhập liệu đã có từ câu hỏi trước ko bị reset 
            dsCauHoiDeThiBody.insertAdjacentHTML('beforeend', 
            `<div class="card shadow-sm mb-4 cau-hoi-item" data-id=${questionID} style="border-radius: 10px;">
                <!-- STT câu, điểm và nút xóa -->
                <input type="hidden" name="cau-hoi-de-thi[${questionID}][ma-cau-hoi]" class="input-ma-cau-hoi" value="${data.Macauhoi}">
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold text-primary">Câu <span class="so-thu-tu">${questionID+1}</span></span>
                    <div class="d-flex align-items-center gap-1">
                        <div class="input-group input-group-sm" style="width: 150px;">
                            <small id="error-diem-${questionID}" class="text-danger"></small>
                            <span class="input-group-text">Điểm</span>
                            <input type="number" step="0.25" min="0" 
                                name="cau-hoi-de-thi[${questionID}][diem]" 
                                class="form-control input-diem" 
                                value="0" required>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="xoaCauHoiKhoiDe(this)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
                <!-- Thông tin câu hỏi -->
                <div class="card-body p-3">
                    <div class="mb-0">
                        <div class="mb-1" style="text-align: justify;">
                            <strong>Nội dung: </strong> ${data.Noidung} 
                        </div>
                        <p class="mb-1"><strong>Chuyên đề:</strong><span class="chuyen-de-cau-hoi">${data.Chuyende}</span></p>
                        <p class="mb-1"><strong>Độ khó:</strong><span class="do-kho-cau-hoi">${data.Dokho}</span></p>
                        ${hinhanh}
                        ${luachon}
                        <div class="text-center mt-2">
                            <a class="btn btn-link btn-sm text-decoration-none" data-bs-toggle="collapse" href="#detail-${data.Macauhoi}">
                                Xem lời giải chi tiết
                            </a>
                        </div>
                        <div class="collapse" id="detail-${data.Macauhoi}">
                            <hr>
                            <p><strong>Lời giải:</strong></p>
                            ${hinhanh_loigiai}
                            <div style="text-align: justify;">${loigiai}</div>
                        </div>
                    </div>
                </div>
            </div>`);
            MathJax.typesetPromise([dsCauHoiDeThiBody]);
            questionID++;
        }
    })
    .catch(error => {
        dsCauHoiDeThiBody.innerHTML += '<p class="text-danger">Có lỗi xảy ra khi tải dữ liệu.</p>';
        console.error('Error:', error);
    });
}
const btnThemCauHoiThuCong = document.getElementById('btn-them-cau-hoi-thu-cong');
if(btnThemCauHoiThuCong != null){
    //Sử dụng lại HTML từ form tạo câu hỏi
    btnThemCauHoiThuCong.addEventListener('click', function(){
        const dsCauHoiDeThiBody = document.getElementById('danh-sach-cau-hoi-de-thi');
        const chuaChonCauHoiPlaceholder = document.getElementById('chua-co-cau-hoi-placeholder');
        if(chuaChonCauHoiPlaceholder != null){ 
            dsCauHoiDeThiBody.innerHTML = "";
        }
        dsCauHoiDeThiBody.insertAdjacentHTML('beforeend', formTaoCauHoiHTML(questionID));
        khoiTaoQuillEditor(questionID);
        renderLuaChon(questionID);
        questionID++;
        capNhatThuTu();
        thongKeTongSoCau();
        // console.log(questionID);
    });
}
function formTaoCauHoiHTML(questionID){
    // console.log(htmlChuyenDe);
    return `
    <div class="card shadow-sm mb-4 cau-hoi-item" data-id=${questionID} style="border-radius: 10px;">
        <!-- STT câu, điểm và nút xóa -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
            <span class="fw-bold text-primary">Câu <span class="so-thu-tu">${questionID+1}</span></span>
            <div class="d-flex align-items-center gap-1">
                <div class="input-group input-group-sm" style="width: 150px;">
                    <small id="error-diem-${questionID}" class="text-danger"></small>
                    <span class="input-group-text">Điểm</span>
                    <input type="number" step="0.25" min="0" 
                        name="cau-hoi-de-thi[${questionID}][diem]" 
                        class="form-control input-diem" 
                        value="0" required">
                </div>
                <button type="button" class="btn btn-outline-info btn-sm border-0" id="btn-preview-cau-hoi-${questionID}"><i class="fas fa-eye pe-none"></i></button>
                <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="xoaCauHoiKhoiDe(this)"><i class="fa-solid fa-trash"></i></button>
            </div>
        </div>
        <div class="card-body p-3">
            <div class="col-md-12">
                <label class="form-label">Nội dung câu hỏi <span class="text-danger">*</span></label>
                <div id="editor-noidung-${questionID}" style="height: 150px;"></div>
                <small id="error-noi-dung-cau-hoi-${questionID}" class="text-danger"></small>
            </div> 
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Hình ảnh câu hỏi</label>
                    <div class="row">
                        <div class="col-9 col-sm-10 col-md-9 col-lg-10"><input id="input-anh-cau-hoi-${questionID}" type="file" class="form-control" name="cau-hoi-de-thi[${questionID}][anh-cau-hoi]" accept="image/*"></div>
                        <div class="col-3 col-sm-2 col-md-3 col-lg-2 ps-0 pe-xxl-4">
                            <button id="btn-preview-anh-cau-hoi-${questionID}" type="button" class="btn btn-primary w-100"><i class="fas fa-eye pe-none"></i></button>
                        </div>
                    </div>
                    <small id="error-hinh-anh-cau-hoi-${questionID}" class="text-danger"></small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Chuyên đề <span class="text-danger">*</span></label>
                    <select class="form-select" name="cau-hoi-de-thi[${questionID}][chuyen-de]">
                        ${htmlChuyenDe}
                    </select>
                    <small id="error-chuyen-de-${questionID}" class="text-danger"></small>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Độ khó <span class="text-danger">*</span></label>
                    <select class="form-select" name="cau-hoi-de-thi[${questionID}][do-kho]">
                        <option value="">-- Chọn độ khó --</option>
                        <option value="Nhận biết">Nhận biết</option>
                        <option value="Thông hiểu">Thông hiểu</option>
                        <option value="VD">Vận dụng</option>
                        <option value="VDC">Vận dụng cao</option>
                    </select>
                    <small id="error-do-kho-${questionID}" class="text-danger"></small>
                </div>
                <!-- Dạng câu hỏi -->
                <div class="col-md-6">
                    <label class="form-label">Dạng câu hỏi <span class="text-danger">*</span></label>
                    <select class="form-select" name="cau-hoi-de-thi[${questionID}][dang-cau-hoi]" id="select-dang-cau-hoi-${questionID}">
                        <option value="Trắc nghiệm" selected>Trắc nghiệm</option>
                        <option value="Điền đáp án">Điền đáp án</option>
                        <option value="Nhận định">Nhận định đúng sai</option>
                    </select>
                    <small id="error-dang-cau-hoi-${questionID}" class="text-danger"></small>
                </div>
            </div>
            <small class="text-danger">*Lưu ý: Thầy/Cô sẽ không thể thay đổi dạng câu hỏi và thêm/xóa đối với dạng nhận định sau khi đã lưu</small>
            <!-- Vùng hiển thị lựa chọn động -->
            <div class="card mb-3 bg-light">
                <div class="card-body" id="dynamic-options-container-${questionID}">
                    <!-- Nội dung sẽ thay đổi theo JS dựa trên Dạng câu hỏi -->
                </div>
                <small id="error-lua-chon-${questionID}" class="text-danger"></small>
                <small id="error-dap-an-${questionID}" class="text-danger"></small>
            </div>
            <!-- Lời giải -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">Lời giải (Giải thích)</label>
                    <div id="editor-loigiai-${questionID}" style="height: 100px;"></div>
                    <small id="error-loi-giai-${questionID}" class="text-danger"></small>
                </div>
            </div>
            <!-- Hình ảnh lời giải -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Hình ảnh lời giải</label>
                    <div class="row">
                        <div class="col-9 col-sm-10 col-md-9 col-lg-10"><input id="input-anh-loi-giai-${questionID}" type="file" class="form-control" name="cau-hoi-de-thi[${questionID}][anh-loi-giai]" accept="image/*"></div>
                        <div class="col-3 col-sm-2 col-md-3 col-lg-2 ps-0 pe-xxl-4">
                            <button id="btn-preview-anh-loi-giai-${questionID}" type="button" class="btn btn-primary w-100"><i class="fas fa-eye pe-none"></i></button>
                        </div>
                    </div>
                    <small id="error-hinh-anh-loi-giai-${questionID}" class="text-danger"></small>
                </div>
            </div>
        </div>
    </div>`;
}
function khoiTaoQuillEditor(questionID){
        const quillNoidung = new Quill(`#editor-noidung-${questionID}`, { 
        theme: 'snow' ,
        placeholder: 'Nhập nội dung tại đây...',
        modules: {
            // Cấu hình thanh công cụ (Toolbar)
            toolbar: [
            [{'header': [1, 2, 3, false]}], // Tiêu đề H1, H2...
            ['bold', 'italic', 'underline', 'strike'], // Định dạng chữ
            [{'color': [] }], // Màu chữ, màu nền
            [{'script': 'sub'}, {'script': 'super'}], //ký hiệu nhỏ trên, dưới
            [{'align': []}], //bộ căn chỉnh
            ['clean'] // Nút xóa định dạng
            ]
        }
    });
    const quillLoigiai = new Quill(`#editor-loigiai-${questionID}`, { 
        theme: 'snow', 
        placeholder: 'Nhập nội dung tại đây...',
        modules: {
            // Cấu hình thanh công cụ (Toolbar)
            toolbar: [
            [{'header': [1, 2, 3, false]}], // Tiêu đề H1, H2...
            ['bold', 'italic', 'underline', 'strike'], // Định dạng chữ
            [{'color': [] }], // Màu chữ, màu nền
            [{'script': 'sub'}, {'script': 'super'}], //ký hiệu nhỏ trên, dưới
            [{'align': []}], //bộ căn chỉnh
            ['clean'] // Nút xóa định dạng
            ]
        }   
    });
}
function capNhatValueCheckBoxNhanDinh(questionID) {
    // Chỉ tìm kiếm các checkbox nằm trong container của câu hỏi này
    const container = document.getElementById(`dynamic-options-container-${questionID}`);
    if (!container) return;
    
    const checkboxNhanDinh = container.getElementsByClassName("ckb-nhan-dinh-cau-hoi-de-thi");
    if(checkboxNhanDinh != null)
        for(let i = 0; i < checkboxNhanDinh.length; i++){
            checkboxNhanDinh[i].value = i;
        }
}
function renderLuaChon(questionID) {
    const dynamic_options_container = document.getElementById(`dynamic-options-container-${questionID}`);
    const selectDangCauHoi = document.getElementById(`select-dang-cau-hoi-${questionID}`);
    
    if (!dynamic_options_container || !selectDangCauHoi) return;

    const type = selectDangCauHoi.value;
    dynamic_options_container.innerHTML = ''; 

    if (type === 'Trắc nghiệm') {
        dynamic_options_container.innerHTML = `<h5>Các lựa chọn trắc nghiệm</h5>`;
        let i = 0;
        ['A', 'B', 'C', 'D'].forEach(label => {
            dynamic_options_container.innerHTML += `
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="cau-hoi-de-thi[${questionID}][correct-index]" value="${i++}"> <span class="ms-2">${label}</span>
                    </div>
                    <input type="text" class="form-control opt-trac-nghiem-${questionID}" name="cau-hoi-de-thi[${questionID}][opt-trac-nghiem][]" placeholder="Nội dung lựa chọn ${label}">
                </div>`;
        });
    } else if (type === 'Nhận định') {
        let i = 0;
        dynamic_options_container.innerHTML = `
           <div class="d-flex justify-content-between">
                <h5>Danh sách nhận định</h5>
                <button type="button" class="btn btn-sm btn-success btn-add-nhandinh" data-id="${questionID}">+ Thêm nhận định</button>
            </div>
            <div id="nhan-dinh-list-${questionID}" class="mt-2">
                <div class="input-group mb-2 nhandinh-item">
                    <input type="text" class="form-control" name="cau-hoi-de-thi[${questionID}][opt-nhan-dinh][]" placeholder="Nhập nhận định">
                    <div class="input-group-text">
                        <input type="checkbox" class="ckb-nhan-dinh-cau-hoi-de-thi" name="cau-hoi-de-thi[${questionID}][correct-indexes][]" value="${i++}"> 
                        <span class="ms-1">Đáp án đúng</span>
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-remove-nhandinh" data-id="${questionID}">&times;</button>
                </div>
            </div>`;
            
        // Kịch bản THPT Quốc gia mới cần 4 nhận định mặc định? Bạn có thể lặp 4 lần ở đây nếu muốn tạo sẵn 4 dòng.
    } else if (type === 'Điền đáp án') {
        dynamic_options_container.innerHTML = `
            <h5 class="form-label">Đáp án đúng</h5>
            <input type="text" class="form-control" name="cau-hoi-de-thi[${questionID}][dap-an-dien]" placeholder="Nhập đáp án">`;
    }
}
const dsCauHoiDeThiBody = document.getElementById('danh-sach-cau-hoi-de-thi');
// Lắng nghe sự kiện thay đổi dạng câu hỏi
dsCauHoiDeThiBody.addEventListener('change', function(e) {
    if (e.target && e.target.id.startsWith('select-dang-cau-hoi-')) {
        // Trích xuất questionID từ ID của thẻ select
        const questionID = e.target.id.replace('select-dang-cau-hoi-', '');
        renderLuaChon(questionID);
    }
});
// Lắng nghe hành động click để thêm/xóa nhận định
dsCauHoiDeThiBody.addEventListener('click', function(e) {
    // XỬ LÝ: BẤM NÚT THÊM NHẬN ĐỊNH
    if (e.target && e.target.classList.contains('btn-add-nhandinh')) {
        const questionID = e.target.getAttribute('data-id');
        const listContainer = document.getElementById(`nhan-dinh-list-${questionID}`);
        
        const nhan_dinh_item = document.createElement('div');
        nhan_dinh_item.className = 'input-group mb-2 nhandinh-item';
        nhan_dinh_item.innerHTML = `
            <input type="text" class="form-control" name="cau-hoi-de-thi[${questionID}][opt-nhan-dinh][]" placeholder="Nhập nhận định">
            <div class="input-group-text">
                <input type="checkbox" class="ckb-nhan-dinh-cau-hoi-de-thi" name="cau-hoi-de-thi[${questionID}][correct-indexes][]"> 
                <span class="ms-1">Đáp án đúng</span>
            </div>
            <button type="button" class="btn btn-outline-danger btn-remove-nhandinh" data-id="${questionID}">&times;</button>`;
            
        listContainer.appendChild(nhan_dinh_item);
        capNhatValueCheckBoxNhanDinh(questionID);
    }

    // XỬ LÝ: BẤM NÚT XÓA NHẬN ĐỊNH
    if (e.target && e.target.classList.contains('btn-remove-nhandinh')) {
        const questionID = e.target.getAttribute('data-id');
        const listContainer = document.getElementById(`nhan-dinh-list-${questionID}`);
        const items = listContainer.querySelectorAll('.nhandinh-item');
        
        if (items.length > 1) {
            e.target.closest('.nhandinh-item').remove();
            capNhatValueCheckBoxNhanDinh(questionID);
        } else {
            alert('Cần có ít nhất một nhận định.');
        }
    }
});
// Hàm cập nhật lại số thứ tự câu hỏi sau khi xóa
function capNhatThuTu() {
    const items = document.getElementsByClassName('cau-hoi-item');
    for(let i = 0; i < items.length; i++){
        const displaySTT = items[i].getElementsByClassName('so-thu-tu');
        // console.log(displaySTT);
        displaySTT[0].innerText = i + 1;
    }
}
// Hàm xóa câu hỏi
function xoaCauHoiKhoiDe(btn) {
    if(confirm("Thầy/Cô có muốn xóa câu hỏi này khỏi đề thi?")) {
        btn.closest('.cau-hoi-item').remove();
        capNhatThuTu();
        // Cập nhật lại thống kê tổng điểm/số câu ở đây
        thongKeTongSoCau();
    }
}
//#endregion

//Xem trước ảnh câu hỏi (câu hỏi tạo thủ công)
//Khi click vào nút preview, ta lấy questionID gán với nút đó và lấy inputAnh theo id lấy đc và gán ảnh tạm trong modal thành link tới input ảnh
const previewAnhCauHoiModal = document.getElementById("preview-anh-cau-hoi-modal");
const previewAnhLoiGiaiModal = document.getElementById("preview-anh-loi-giai-modal");
const previewAnhCauHoiImg = document.getElementById("preview-anh-cau-hoi-img");
const previewAnhLoiGiaiImg = document.getElementById("preview-anh-loi-giai-img");
dsCauHoiDeThiBody.addEventListener('click', function(e) {
    if (e.target && e.target.id.startsWith('btn-preview-anh-cau-hoi-')) {
        // Trích xuất questionID từ ID của thẻ input ảnh
        const questionID = e.target.id.replace('btn-preview-anh-cau-hoi-', '');
        const inputAnhCauHoi = document.getElementById(`input-anh-cau-hoi-${questionID}`);
        const [file] = inputAnhCauHoi.files;
        if (file) {
            previewAnhCauHoiImg.src = URL.createObjectURL(file);
        }else{
            //xóa thuộc tính src để hình ảnh ko hiển thị lẫn khi ảnh trong modal được chọn ở câu khác
            previewAnhCauHoiImg.removeAttribute('src'); 
        }
        const myModal = new bootstrap.Modal(previewAnhCauHoiModal);
        myModal.show();
    }
    if (e.target && e.target.id.startsWith('btn-preview-anh-loi-giai-')) {
        // Trích xuất questionID từ ID của thẻ input ảnh
        const questionID = e.target.id.replace('btn-preview-anh-loi-giai-', '');
        const inputAnhLoiGiai = document.getElementById(`input-anh-loi-giai-${questionID}`);
        const [file] = inputAnhLoiGiai.files;
        if (file) {
            previewAnhLoiGiaiImg.src = URL.createObjectURL(file);
        }else{
            //xóa thuộc tính src để hình ảnh ko hiển thị lẫn khi ảnh trong modal được chọn ở câu khác
            previewAnhLoiGiaiImg.removeAttribute('src');
        }
        const myModal = new bootstrap.Modal(previewAnhLoiGiaiModal);
        myModal.show();
    }
});

//#region Logic xem trước câu hỏi
//Javascript xử lý ajax xem chi tiết câu hỏi, ảnh lời giải và ảnh câu hỏi lấy từ Logic xem ảnh câu hỏi, lời giải ở trên
dsCauHoiDeThiBody.addEventListener('click', function(e) {
    if (e.target && e.target.id.startsWith('btn-preview-cau-hoi-')){
        console.log(e.target);
        // Trích xuất questionID từ ID nút preview câu hỏi
        const questionID = e.target.id.replace('btn-preview-cau-hoi-', '');
        const modalCauHoiContent = document.getElementById('modal-cau-hoi-content');
        // Hiển thị modal trắng trước
        const modalPreviewCauHoi = new bootstrap.Modal(document.getElementById('preview-cau-hoi-modal'));
        modalPreviewCauHoi.show();
        const selectDangCauHoi = document.getElementById(`select-dang-cau-hoi-${questionID}`);
        if(selectDangCauHoi != null){
            const dangcauhoi = selectDangCauHoi.value;
             switch(dangcauhoi){
                case "Trắc nghiệm":{
                    const labels = ['A', 'B', 'C', 'D'];
                    const options = document.querySelectorAll(`input.opt-trac-nghiem-${questionID}`); //lấy các lựa chọn
                    const correctAns = document.querySelector(`input[name*='cau-hoi-de-thi[${questionID}][correct-index]']:checked`); //lấy radio button xác định lựa chọn đúng
                    luachon = `<div class="d-flex flex-column"><strong>Lựa chọn: </strong>`;
                    let i = 0;
                    options.forEach((option, index)=>{
                        if(correctAns !== null && index === parseInt(correctAns.value)){
                            luachon = luachon + `<p class="my-1 ms-3 text-success fw-bold">${labels[i]}. ${option.value}</p>`;
                        }else{
                            luachon = luachon + `<p class="my-1 ms-3">${labels[i]}. ${option.value}</p>`;
                        }
                        i++;
                    });
                    luachon = luachon + `</div>`; 
                    break;
                }
                case "Nhận định":{
                    luachon = `<div class="d-flex flex-column"><strong>Nhận định: </strong>`;
                    const options = document.querySelectorAll(`input[name*='cau-hoi-de-thi[${questionID}][opt-nhan-dinh][]']`); //lấy các lựa chọn
                    const correctAns = document.querySelectorAll(`input[name*='cau-hoi-de-thi[${questionID}][correct-indexes][]']:checked`); //lấy checkbox xác định lựa chọn đúng
                    
                    options.forEach((option, index)=>{
                        if(correctAns !== null && correctAns.length !== 0){
                            is_correct = false; //biến cờ, xem lựa chọn hiện tại có nằm trong mảng chứa index các opt đúng ko
                            correctAns.forEach((correctIndex)=>{
                                if(parseInt(correctIndex.value) == index){
                                    is_correct = true;
                                    return true;
                                }
                            });
                            if(is_correct){
                                luachon = luachon + `<p class="my-1 ms-3 text-success">${index+1}. ${option.value} (Đúng)</p>`;
                            }else{
                                luachon = luachon + `<p class="my-1 ms-3 text-danger">${index+1}. ${option.value} (Sai)</p>`;
                            }
                        }else{
                            luachon = luachon + `<p class="my-1 ms-3 text-danger">${index+1}. ${option.value} (Sai)</p>`;
                        }
                    });
                    luachon = luachon + `</div>`; 
                    break;
                } 
                case "Điền đáp án":{
                    const dapAnDien = document.querySelector(`input[name*='cau-hoi-de-thi[${questionID}][dap-an-dien]']`);
                    luachon = `<p class="my-1 text-success">
                                <strong>Đáp án: </strong> ${dapAnDien.value}
                                </p>`;
                    break;
                } 
            }
            //Lấy nội dung câu hỏi từ Quill dựa vào questionID
            const quillNoiDung = document.getElementById(`editor-noidung-${questionID}`);
            let editorNoiDungCore = "";
            if(quillNoiDung !== null){
                editorNoiDungCore = quillNoiDung.querySelector('.ql-editor').innerHTML; 
            }
            //Lấy lời giải từ Quill dựa vào questionID
            const quillLoiGiai = document.getElementById(`editor-loigiai-${questionID}`);
            let editorLoiGiaiCore = "";
            if(quillLoiGiai !== null){
                editorLoiGiaiCore = quillLoiGiai.querySelector('.ql-editor').innerHTML; 
            }
            //Gán src tạm của ảnh câu hỏi đã chọn (nếu có) và thẻ img trong modal preview ảnh câu hỏi
            const inputAnhCauHoi = document.getElementById(`input-anh-cau-hoi-${questionID}`);
            const [fileAnhCauHoi] = inputAnhCauHoi.files;
            if (fileAnhCauHoi) {
                previewAnhCauHoiImg.src = URL.createObjectURL(fileAnhCauHoi);
            }else{
                //xóa thuộc tính src để hình ảnh ko hiển thị lẫn khi ảnh trong modal được chọn ở câu khác
                previewAnhCauHoiImg.removeAttribute('src'); 
            }
            //Gán src tạm của ảnh lời giải đã chọn (nếu có) và thẻ img trong modal preview ảnh lời giải
            const inputAnhLoiGiai = document.getElementById(`input-anh-loi-giai-${questionID}`);
            const [fileAnhLoiGiai] = inputAnhLoiGiai.files;
            if (fileAnhLoiGiai) {
                previewAnhLoiGiaiImg.src = URL.createObjectURL(fileAnhLoiGiai);
            }else{
                //xóa thuộc tính src để hình ảnh ko hiển thị lẫn khi ảnh trong modal được chọn ở câu khác
                previewAnhLoiGiaiImg.removeAttribute('src'); 
            }
            // console.log(hinhanh);
            modalCauHoiContent.innerHTML = 
            `<div class="card shadow-sm mb-3" style="border-radius: 10px;">
                <div class="card-body p-3">
                    <div class="mb-3">
                        <p class="mb-1" style="text-align: justify;">
                            <strong>Nội dung: </strong> ${editorNoiDungCore}
                        </p>
                        <div class="d-flex flex-column mb-1">
                            <strong>Hình ảnh câu hỏi: </strong>
                            <hr><img class="img-fluid mx-auto" src='${previewAnhCauHoiImg.src}'><hr>
                        </div>
                        ${luachon}
                        <div class="d-flex flex-column mb-1">
                            <strong>Hình ảnh lời giải: </strong>
                            <hr><img class="img-fluid mx-auto" src='${previewAnhLoiGiaiImg.src}'><hr>
                        </div>
                        <p class="mb-1" style="text-align: justify;">
                            <strong>Lời giải: </strong> ${editorLoiGiaiCore}
                        </p>
                    </div>
                </div>
            </div>`;
            MathJax.typesetPromise([modalCauHoiContent]);
        }        
    }
});
//#endregion

//#region Xử lý tạo đề thi
//AJAX tạo đề thi
const btnSaveDeThi = document.getElementById('btn-save-de-thi');
if(btnSaveDeThi != null){
    btnSaveDeThi.addEventListener('click', function(e){
        e.preventDefault();
        const formTaoDeThi = document.getElementById('form-tao-de-thi');
        const formData = formTaoDeThi!=null?new FormData(formTaoDeThi):null;
        const cauHoiItems = document.getElementsByClassName('cau-hoi-item');
        if(cauHoiItems != null){
            //Duyệt qua danh sách câu hỏi lấy nội dung từ Quill (dành cho câu hỏi thủ công)
            for(let i = 0; i < cauHoiItems.length; i++){
                const questionID = cauHoiItems[i].dataset.id;
                // console.log(questionID);
                const quillNoiDung = document.getElementById(`editor-noidung-${questionID}`);
                // console.log(quillNoiDung);
                if(quillNoiDung !== null){
                    const editorCore = quillNoiDung.querySelector('.ql-editor'); 
                    formData.append(`cau-hoi-de-thi[${questionID}][noi_dung_cau_hoi]`, editorCore.innerHTML);
                }
                const quillLoiGiai = document.getElementById(`editor-loigiai-${questionID}`);
                if(quillLoiGiai !== null){
                    const editorCore = quillLoiGiai.querySelector('.ql-editor'); 
                    formData.append(`cau-hoi-de-thi[${questionID}][loi_giai]`, editorCore.innerHTML);
                }
                const correctAnsNhanDinh = cauHoiItems[i].getElementsByClassName("ckb-nhan-dinh-cau-hoi-de-thi"); //lấy checkbox xác định nhận định đúng
                // console.log(correctAnsNhanDinh);
                if(correctAnsNhanDinh !== null){
                    for(let i = 0; i < correctAnsNhanDinh.length; i++){
                        formData.append(`cau-hoi-de-thi[${questionID}][correct_indexes][]`, correctAnsNhanDinh[i].checked ? 1 : 0);
                    }
                }
            }
        }
        fetch(WEB_ROOT + "/giaovien/dethi/postTaoDeThi", {
            method: "POST", 
            body: formData
        })
        .then(response=> response.json())
        .then(data=>{
            console.log(data);
            //Xóa sạch lỗi trước
            xoaLoiDeThi();
            const itemCauHoi = document.getElementsByClassName('cau-hoi-item');
            if(itemCauHoi.length > 0){
                for(let i = 0; i < itemCauHoi.length; i++){
                    const questionID = itemCauHoi[i].dataset.id; 
                    xoaLoiCauHoi(questionID);
                }
            }
            //Hiển thị message bằng toast
            const toastEl = document.getElementById('thongbaoToast');
            const toast = new bootstrap.Toast(toastEl);
            const toastBody = document.querySelector('#thongbaoToast .toast-body');
            if(data.status){
                toastBody.innerHTML = `<i class="fas fa-check-circle me-2" style="color: #28a745;"></i>${data.message}`;
                toast.show();
                toastEl.addEventListener('hidden.bs.toast', function () {
                    location.reload();
                });
            }else{
                toastBody.innerHTML = `<i class="fa-solid fa-circle-exclamation me-2" style="color: red;"></i>${data.message}`;
                toast.show();
                baoLoiDeThi(data.errorsDeThi);
                if(data.errorsCauHoi != null){
                    if(itemCauHoi.length > 0){
                        for(let i = 0; i < itemCauHoi.length; i++){
                            const questionID = itemCauHoi[i].dataset.id;
                            if(data.errorsCauHoi[questionID] != null){
                                baoLoiCauHoi(questionID, data.errorsCauHoi[questionID]);
                            }
                        }
                    }
                }
            } 
        })
    });
}

function baoLoiDeThi(errorDeThi){
    const errorTenDeThi = document.getElementById('error-ten-de-thi');
    if(errorTenDeThi != null)
        if(errorDeThi.ten_de_thi != null)
        errorTenDeThi.innerHTML = errorDeThi.ten_de_thi;

    const errorMonHoc = document.getElementById('error-mon-hoc');
    if(errorMonHoc != null)
        if(errorDeThi.mon_hoc != null)
            errorMonHoc.innerHTML = errorDeThi.mon_hoc;

    const errorDoKhoDeThi = document.getElementById('error-do-kho-de-thi');
    if(errorDoKhoDeThi != null)
        if(errorDeThi.do_kho_de_thi != null)
            errorDoKhoDeThi.innerHTML = errorDeThi.do_kho_de_thi ;
    
    const errorThoiGianLam = document.getElementById('error-thoi-gian-lam');
    if(errorThoiGianLam != null)
        if(errorDeThi.thoi_gian_lam != null)
            errorThoiGianLam.innerHTML = errorDeThi.thoi_gian_lam;
    
    const errorLopLamDe = document.getElementById('error-lop-lam-de');
    if(errorLopLamDe != null)
        if(errorDeThi.lop_lam_de != null)
        errorLopLamDe.innerHTML = errorDeThi.lop_lam_de;

    const errorThoiHanBatDau = document.getElementById('error-thoi-han-bat-dau');
    if(errorThoiHanBatDau != null)
        if(errorDeThi.thoi_han_bat_dau != null)
        errorThoiHanBatDau.innerHTML = errorDeThi.thoi_han_bat_dau;
    
    const errorThoiHanKetThuc = document.getElementById('error-thoi-han-ket-thuc');
    if(errorThoiHanKetThuc != null)
        if(errorDeThi.thoi_han_ket_thuc != null)
            errorThoiHanKetThuc.innerHTML = errorDeThi.thoi_han_ket_thuc;
}
function xoaLoiDeThi(){
    const errorTenDeThi = document.getElementById('error-ten-de-thi');
    if(errorTenDeThi != null)
        errorTenDeThi.innerHTML = ""

    const errorMonHoc = document.getElementById('error-mon-hoc');
    if(errorMonHoc != null)
        errorMonHoc.innerHTML = "";

    const errorDoKhoDeThi = document.getElementById('error-do-kho-de-thi');
    if(errorDoKhoDeThi != null)
        errorDoKhoDeThi.innerHTML = "";
    
    const errorThoiGianLam = document.getElementById('error-thoi-gian-lam');
    if(errorThoiGianLam != null)
        errorThoiGianLam.innerHTML = "";
    
    const errorLopLamDe = document.getElementById('error-lop-lam-de');
    if(errorLopLamDe != null)
        errorLopLamDe.innerHTML = '';

    const errorThoiHanBatDau = document.getElementById('error-thoi-han-bat-dau');
    if(errorThoiHanBatDau != null)
        errorThoiHanBatDau.innerHTML = "";
    
    const errorThoiHanKetThuc = document.getElementById('error-thoi-han-ket-thuc');
    if(errorThoiHanKetThuc != null)
        errorThoiHanKetThuc.innerHTML = "";
}
function baoLoiCauHoi(questionID, errorCauHoi){
        const errorDiem = document.getElementById(`error-diem-${questionID}`);
        if(errorDiem != null)
            if(errorCauHoi['diem'] != null)
                errorDiem.innerHTML = errorCauHoi['diem'];

        const errorNoiDungCauHoi = document.getElementById(`error-noi-dung-cau-hoi-${questionID}`);
        if(errorNoiDungCauHoi != null)
            if(errorCauHoi['noi_dung_cau_hoi'] != null)
                errorNoiDungCauHoi.innerHTML = errorCauHoi['noi_dung_cau_hoi'];

        const errorHinhAnhCauHoi = document.getElementById(`error-anh-cau-hoi-${questionID}`);
        if(errorHinhAnhCauHoi != null)
            if(errorCauHoi['anh_cau_hoi'] != null)
                errorHinhAnhCauHoi.innerHTML = errorCauHoi['anh_cau_hoi'];

        const errorChuyenDe = document.getElementById(`error-chuyen-de-${questionID}`);
        if(errorChuyenDe != null)
            if(errorCauHoi['chuyen_de'] != null)
                errorChuyenDe.innerHTML = errorCauHoi['chuyen_de'];

        const errorDoKho = document.getElementById(`error-do-kho-${questionID}`);
        if(errorDoKho != null)
            if(errorCauHoi['do_kho'] != null)
                errorDoKho.innerHTML = errorCauHoi['do_kho'];

        const errorDangCauHoi = document.getElementById(`error-dang-cau-hoi-${questionID}`);
        if(errorDangCauHoi != null)
            if(errorCauHoi['dang_cau_hoi'] != null)
                errorDangCauHoi.innerHTML = errorCauHoi['dang_cau_hoi'];

        const errorLuaChon = document.getElementById(`error-lua-chon-${questionID}`);
        if(errorLuaChon != null)
            if(errorCauHoi['lua_chon'] != null)
                errorLuaChon.innerHTML = errorCauHoi['lua_chon'];

        const errorDapAn = document.getElementById(`error-dap-an-${questionID}`);
        if(errorDapAn != null)
            if(errorCauHoi['dap_an'] != null)
                errorDapAn.innerHTML = errorCauHoi['dap_an'];

        const errorLoiGiai = document.getElementById(`error-loi-giai-${questionID}`);
        if(errorLoiGiai != null)
            if(errorCauHoi['loi_giai'] != null)
                errorLoiGiai.innerHTML = errorCauHoi['loi_giai'];

        const errorHinhAnhLoiGiai = document.getElementById(`error-hinh-anh-loi-giai-${questionID}`);
        if(errorHinhAnhLoiGiai != null)
            if(errorCauHoi['anh_loi_giai'] != null)
                errorHinhAnhLoiGiai.innerHTML = errorCauHoi['anh_loi_giai'];
}
function xoaLoiCauHoi(questionID){
    const errorDiem = document.getElementById(`error-diem-${questionID}`);
    if(errorDiem != null)
        errorDiem.innerHTML = "";

    const errorNoiDungCauHoi = document.getElementById(`error-noi-dung-cau-hoi-${questionID}`);
    if(errorNoiDungCauHoi != null)
        errorNoiDungCauHoi.innerHTML = "";

    const errorHinhAnhCauHoi = document.getElementById(`error-anh-cau-hoi-${questionID}`);
    if(errorHinhAnhCauHoi != null)
        errorHinhAnhCauHoi.innerHTML = "";

    const errorChuyenDe = document.getElementById(`error-chuyen-de-${questionID}`);
    if(errorChuyenDe != null)
        errorChuyenDe.innerHTML = "";

    const errorDoKho = document.getElementById(`error-do-kho-${questionID}`);
    if(errorDoKho != null)
        errorDoKho.innerHTML = "";

    const errorDangCauHoi = document.getElementById(`error-dang-cau-hoi-${questionID}`);
    if(errorDangCauHoi != null)
        errorDangCauHoi.innerHTML = "";

    const errorLuaChon = document.getElementById(`error-lua-chon-${questionID}`);
    if(errorLuaChon != null)
        errorLuaChon.innerHTML = "";

    const errorDapAn = document.getElementById(`error-dap-an-${questionID}`);
    if(errorDapAn != null)
        errorDapAn.innerHTML = "";

    const errorLoiGiai = document.getElementById(`error-loi-giai-${questionID}`);
    if(errorLoiGiai != null)
        errorLoiGiai.innerHTML = "";

    const errorHinhAnhLoiGiai = document.getElementById(`error-hinh-anh-loi-giai-${questionID}`);
    if(errorHinhAnhLoiGiai != null)
        errorHinhAnhLoiGiai.innerHTML = "";
}

const btnThongKeDeThi = document.getElementById('btn-thong-ke-de-thi');
if(btnThongKeDeThi != null){
    btnThongKeDeThi.addEventListener('click', function(){
        thongKeTongSoCau();
        thongKeTongSoDiem();
        thongKeChuyenDe();
        thongKeDoKho();
    })
}
function thongKeTongSoCau(){
    const cauHoiItem = document.querySelectorAll('.cau-hoi-item');
    const statTongCau = document.getElementById('stat-tong-cau');
    if(statTongCau != null)
        statTongCau.innerText = cauHoiItem.length;
}
function thongKeTongSoDiem(){
    const inputDiem = document.querySelectorAll('.input-diem');
    const statTongDiem = document.getElementById('stat-tong-diem');
    if(statTongDiem != null){
        let tongDiem = 0;
        let soCauCoDiem = 0;
        inputDiem.forEach(input=>{
            if(!Number.isNaN(parseFloat(input.value))){
                const diem = parseFloat(input.value)
                tongDiem += diem;
                if(diem > 0){
                    soCauCoDiem++; //xác định số câu giáo viên đã thiết lập điểm
                }
            }
        });
        statTongDiem.innerText = tongDiem + ` (Thầy/Cô đã thiết lập điểm cho ${soCauCoDiem}/${inputDiem.length} câu)`;
    }
}
function thongKeChuyenDe(){
    const cauHoiItem = document.querySelectorAll('.cau-hoi-item');
    const statChuyenDe = document.getElementById('stat-chuyen-de');
    let objChuyenDe = {};
    if(statChuyenDe != null){
        //lấy chuyên đề từ câu hỏi thêm thủ công
        cauHoiItem.forEach(item=>{
            const questionID = item.dataset.id;
            const selectChuyenDe = item.querySelector(`select[name*='cau-hoi-de-thi[${questionID}][chuyen-de]']`);
            if(selectChuyenDe != null){
                // lấy text chuyên đề được chọn
                // console.log(selectChuyenDe.options[selectChuyenDe.selectedIndex].text);
                const chuyenDeText = selectChuyenDe.options[selectChuyenDe.selectedIndex].text;
                if(chuyenDeText in objChuyenDe){
                    objChuyenDe[chuyenDeText] += 1;
                }else{
                    objChuyenDe[chuyenDeText] = 1;
                }
            }
        });
        //lấy chuyên đề từ câu hỏi thêm từ ngân hàng
        const chuyenDeCauHoi = document.querySelectorAll(".chuyen-de-cau-hoi");
        if(chuyenDeCauHoi.length > 0){
            chuyenDeCauHoi.forEach(chuyende=>{
                const chuyenDeText = chuyende.innerText;
                if(chuyenDeText in objChuyenDe){
                    objChuyenDe[chuyenDeText] += 1;
                }else{
                    objChuyenDe[chuyenDeText] = 1;
                }
            })
        }
        // console.log(objChuyenDe);
        //Sắp xếp theo thứ tự giảm dần
        const sortedArrayChuyenDe = Object.entries(objChuyenDe).sort((a, b) => b[1] - a[1]); //chuyển về mảng mới sắp xếp đc
        const sortedObject = Object.fromEntries(sortedArrayChuyenDe); //chuyển lại về object
        const tongsocau = cauHoiItem.length;
        statChuyenDe.innerHTML = "";
        for(const key in sortedObject){
            let tenchuyende = key;
            const soluong = sortedObject[tenchuyende];
            const phantram = (soluong/tongsocau)*100;
            // console.log(tenchuyende + ": " + soluong);
            if(tenchuyende == "-- Tất cả chuyên đề --"){
                tenchuyende = "Chưa chọn chuyên đề";
            }
            statChuyenDe.innerHTML +=`
            <div class="d-flex align-items-center mb-1 gap-2 pb-2 border-bottom">
                <p class="ten-chuyen-de col-4 mb-0 text-nowrap"><strong>${tenchuyende}</strong></p>
                <div class="col-6 progress-container">
                    <div class="progress-bar" style="width: ${phantram}%;"><span class="fs-6">${phantram.toFixed(2)}%</span></div>
                </div>
                <p class="col-2 mb-0">[${soluong} câu]</p>
            </div>`; 
        }
    }
}
function thongKeDoKho(){
    const cauHoiItem = document.querySelectorAll('.cau-hoi-item');
    const statDoKho = document.getElementById('stat-do-kho');
    let objDoKho = {
        "Nhận biết":0,
        "Thông hiểu":0,
        "Vận dụng":0,
        "Vận dụng cao":0,
        "-- Chọn độ khó --":0
    };
    if(statDoKho != null){
        //lấy chuyên đề từ câu hỏi thêm thủ công
        cauHoiItem.forEach(item=>{
            const questionID = item.dataset.id;
            const selectDoKho = item.querySelector(`select[name*='cau-hoi-de-thi[${questionID}][do-kho]']`);
            if(selectDoKho != null){
                // lấy text độ khó được chọn
                // console.log(selectDoKho.options[selectDoKho.selectedIndex].text);
                const doKhoText = selectDoKho.options[selectDoKho.selectedIndex].text;
                if(doKhoText in objDoKho){
                    objDoKho[doKhoText] += 1;
                }
            }
        });
        //lấy độ khó từ câu hỏi thêm từ ngân hàng
        const doKhoCauHoi = document.querySelectorAll(".do-kho-cau-hoi");
        if(doKhoCauHoi.length > 0){
            doKhoCauHoi.forEach(dokho=>{
                const doKhoText = dokho.innerText;
                if(doKhoText in objDoKho){
                    objDoKho[doKhoText] += 1;
                }
            })
        }
        // console.log(objDoKho);
        const tongsocau = cauHoiItem.length;
        statDoKho.innerHTML = "";
        for(const key in objDoKho){
            let tendokho = key;
            const soluong = objDoKho[tendokho];
            const phantram = (soluong/tongsocau)*100;
            if(tendokho == "-- Chọn độ khó --"){
                tendokho = "Chưa chọn độ khó";
            }
            let bg_color = '#4caf4f6d'; //màu gốc
            switch(tendokho){
                case "Nhận biết" : bg_color = 'rgba(54, 163, 235, 0.7)'; break;
                case "Thông hiểu" : bg_color = 'rgba(75, 192, 192, 0.7)'; break;
                case "Vận dụng" : bg_color = 'rgba(255, 206, 86, 0.7)'; break;
                case "Vận dụng cao" : bg_color = 'rgba(255, 99, 132, 0.7)'; break;
            }
            if(tendokho != 'Chưa chọn độ khó'){
                statDoKho.innerHTML +=`
                <div class="d-flex align-items-center mb-1 gap-2 pb-2 border-bottom">
                    <p class="ten-chuyen-de col-4 mb-0 text-nowrap"><strong>${tendokho}</strong></p>
                    <div class="col-6 progress-container">
                        <div class="progress-bar" style="width: ${phantram}%; background-color:${bg_color}">${phantram.toFixed(2)}%</div>
                    </div>
                    <p class="col-2 mb-0">[${soluong} câu]</p>
                </div>`; 
            }else{
                if(soluong != 0){ //nếu số lượng = 0 thì ko hiển thị dòng Chưa chọn câu hỏi
                    statDoKho.innerHTML +=`
                    <div class="d-flex align-items-center mb-1 gap-2 pb-2 border-bottom">
                        <p class="ten-chuyen-de col-4 mb-0 text-nowrap"><strong>${tendokho}</strong></p>
                        <div class="col-6 progress-container">
                            <div class="progress-bar" style="width: ${phantram}%; background-color:${bg_color}">${phantram.toFixed(2)}%</div>
                        </div>
                        <p class="col-2 mb-0">[${soluong} câu]</p>
                    </div>`; 
                }
            }
            
        }
    }
}
//#endregion

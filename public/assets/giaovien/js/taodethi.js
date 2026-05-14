//#region Xử lý logic hiển thị checkbox lớp học theo môn học và hiển thị các chuyên đề theo môn học trong bộ lọc
const selectMonHoc = document.getElementById('select-mon-hoc');
if(selectMonHoc != null){
    selectMonHoc.addEventListener('change', function(){
        const maMonHoc = selectMonHoc.value;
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
            // console.log(data);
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
                console.log(data);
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




document.addEventListener('DOMContentLoaded', function() {
    //#region Khởi tạo vùng nhập văn bản bằng Quill.js
    // Khởi tạo Quill cho Nội dung và Lời giải
    const quillNoidung = new Quill('#editor-noidung', { 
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
    const quillLoigiai = new Quill('#editor-loigiai', { 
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
    // Định nghĩa danh sách Tooltip
    const tooltips = {
      'ql-bold': 'In đậm (Ctrl+B)',
      'ql-italic': 'In nghiêng (Ctrl+I)',
      'ql-underline': 'Gạch chân (Ctrl+U)',
      'ql-strike': 'Gạch ngang',
      'ql-color-picker': 'Màu chữ',
      'ql-icon-picker': 'Căn chỉnh',
      'ql-clean': 'Xóa định dạng'
    };

    // Hàm gán Tooltip
    function addTooltips() {
      //cú pháp Destructuring assignment, kết quả là biến className nhận key trong tooltips còn text nhận value
      for (const [className, text] of Object.entries(tooltips)) {
        // Tìm các nút hoặc thẻ span có class tương ứng của Quill
        const elements = document.querySelectorAll(`.${className}`);
        elements.forEach(el => {
          el.setAttribute('title', text);
        });
      }
    }
    addTooltips();
    //#endregion

    //#region Logic thay đổi giao diện theo Dạng câu hỏi
    function capNhatValueCheckBoxNhanDinh(){
        //cập nhật lại value sau mỗi lần thêm/xóa nhận định
        const checkboxNhanDinh = document.querySelectorAll("input[name*='correct_indexes[]']");//các checkbox xác định opt được tick
        checkboxNhanDinh.forEach((checkbox,index) => {
            checkbox.value = index; //duyệt qua các checkbox và reset giá trị thuộc tính value về theo đúng thứ tự từ trên xuống
        });
    }
    const dangCauHoiSelect = document.getElementById('dangcauhoi');
    const dynamic_options_container = document.getElementById('dynamic-options-container');
    //Phương thức render giao diện điền lựa chọn tùy theo dạng câu hỏi (trắc nghiệm, nhận định, điền đáp)
    function renderLuaChon() {
        // correct_index là của dạng trắc nghiệm còn correct_indexes là của dạng nhận định, sử dụng value là index (0,1,2) để xác định lựa chọn đúng
        const type = dangCauHoiSelect.value;
        dynamic_options_container.innerHTML = ''; 
        let i = 0;
        if (type === 'Trắc nghiệm') {
            dynamic_options_container.innerHTML = `<h5>Các lựa chọn trắc nghiệm</h5>`;
            ['A', 'B', 'C', 'D'].forEach(label => {
                dynamic_options_container.innerHTML += `
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input type="radio" name="correct-index" value="${i++}"> <span class="ms-2">${label}</span>
                        </div>
                        <input type="text" class="form-control opt-trac-nghiem" name="opt-trac-nghiem[]" placeholder="Nội dung lựa chọn ${label}">
                    </div>`;
            });
        } else if (type === 'Nhận định') {
            let i = 0;
            dynamic_options_container.innerHTML = `
                <div class="d-flex justify-content-between">
                    <h5>Danh sách nhận định</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addNhanDinh">+ Thêm nhận định</button>
                </div>
                <div id="nhan-dinh-list" class="mt-2">
                    <div class="input-group mb-2 nhandinh-item">
                        <input type="text" class="form-control" name="opt-nhan-dinh[]" placeholder="Nhập nhận định">
                        <div class="input-group-text">
                            <input type="checkbox" name="correct-indexes[]" value="${i++}"> 
                            <span class="ms-1">Đáp án đúng</span>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-remove-nhandinh">&times;</button>
                    </div>
                </div>`;
            //Xử lý sự kiện bấm nút Thêm nhận định (tạo 1 đoạn HTML giống bên trên từ đoạn name="opt-nhan-dinh[])
            document.getElementById('addNhanDinh').addEventListener('click', function() {
                const nhan_dinh_item = document.createElement('div'); //tạo 1 phần tử div có vai trò là nhan_dinh_item
                nhan_dinh_item.className = 'input-group mb-2 nhandinh-item';
                nhan_dinh_item.innerHTML = 
                `<input type="text" class="form-control" name="opt-nhan-dinh[]" placeholder="Nhập nhận định">
                <div class="input-group-text">
                    <input type="checkbox" name="correct-indexes[]" value="${i++}">
                    <span class="ms-1">Đáp án đúng</span>
                </div>
                <button type="button" class="btn btn-outline-danger btn-remove-nhandinh">&times;</button>`;
                document.getElementById('nhan-dinh-list').appendChild(nhan_dinh_item);
                capNhatValueCheckBoxNhanDinh();
            });
            //Xử lý sự kiện bấm nút Xóa nhận định, khi người dùng bấm vào đúng nút Xóa trong dynamic-options-container 
            //thì sẽ xóa nhận định tương ứng
            document.getElementById('dynamic-options-container').addEventListener('click', function(e) {
                // Kiểm tra nếu phần tử được click có class xóa nhận định
                if (e.target && e.target.classList.contains('btn-remove-nhandinh')) {
                    const items = document.querySelectorAll('.nhandinh-item'); //lấy tất cả các nhận định item hiện có
                    // Luồng phụ: Chỉ cho phép xóa nếu có nhiều hơn 1 nhận định
                    // (Tránh trường hợp xóa sạch không còn ô nhập nào)
                    if (items.length > 1) {
                        e.target.closest('.nhandinh-item').remove(); //xóa phần tử div có .nhandinh-item gần nhất của nút xóa được bấm
                    } else {
                        alert('Cần có ít nhất một nhận định.');
                    }
                    capNhatValueCheckBoxNhanDinh();
                }
            });
        } else if (type === 'Điền đáp án') {
            dynamic_options_container.innerHTML = `
                <h5 class="form-label">Đáp án đúng</h5>
                <input type="text" class="form-control" name="dap-an-dien" placeholder="Nhập đáp án">`;
        }
    }
    
    dangCauHoiSelect.addEventListener('change', renderLuaChon);
    renderLuaChon(); // Chạy lần đầu
    //#endregion

    //#region Logic hiển thị môn học khi thay đổi chuyên đề
        const selectChuyenDe = document.getElementById('select-chuyen-de');
        const inputMonHoc = document.getElementById('input-mon-hoc');

        // Lắng nghe sự kiện thay đổi giá trị của select
        selectChuyenDe.addEventListener('change', function() {
            // Lấy option đang được người dùng chọn
            const selectedOption = this.options[this.selectedIndex];
            
            // Lấy giá trị từ thuộc tính data-ten-mon-hoc
            const tenMonHoc = selectedOption.getAttribute('data-ten-mon-hoc');

            // Nếu có giá trị (không phải option mặc định) thì gán vào input, ngược lại thì xóa trống
            if (tenMonHoc) {
                inputMonHoc.value = tenMonHoc;
            } else {
                inputMonHoc.value = "";
            }
        });
    //#endregion
    
    //#region Logic xem preview ảnh câu hỏi và ảnh lời giải
        //Bắt sự kiện thay đổi của input tải ảnh và thay vào thuộc tính src của ảnh trong modal, nút preview để mở modal
        const btnPreviewAnhCauHoi = document.getElementById("btn-preview-anh-cau-hoi");
        const inputAnhCauHoi = document.getElementById("input-anh-cau-hoi");
        const previewAnhCauHoiModal = document.getElementById("preview-anh-cau-hoi-modal");
        const previewAnhCauHoiImg = document.getElementById("preview-anh-cau-hoi-img");
        inputAnhCauHoi.onchange = function(){
            const [file] = inputAnhCauHoi.files;
            if (file) {
                // Create a temporary local URL for the selected file
                previewAnhCauHoiImg.src = URL.createObjectURL(file);
            }
        }
        btnPreviewAnhCauHoi.addEventListener('click',function(){
            const myModal = new bootstrap.Modal(previewAnhCauHoiModal);
            myModal.show();
        });
        const btnPreviewAnhLoiGiai = document.getElementById("btn-preview-anh-loi-giai");
        const inputAnhLoiGiai = document.getElementById("input-anh-loi-giai");
        const previewAnhLoiGiaiModal = document.getElementById("preview-anh-loi-giai-modal");
        const previewAnhLoiGiaiImg = document.getElementById("preview-anh-loi-giai-img");
        inputAnhLoiGiai.onchange = function(){
            const [file] = inputAnhLoiGiai.files;
            if (file) {
                // Create a temporary local URL for the selected file
                previewAnhLoiGiaiImg.src = URL.createObjectURL(file);
            }
        }
        btnPreviewAnhLoiGiai.addEventListener('click',function(){
            const myModal = new bootstrap.Modal(previewAnhLoiGiaiModal);
            myModal.show();
        });
    //#endregion
    
    //#region Logic xem trước câu hỏi
        //Javascript xử lý ajax xem chi tiết câu hỏi, ảnh lời giải và ảnh câu hỏi lấy từ Logic xem ảnh câu hỏi, lời giải ở trên
        document.getElementById('btn-preview-cau-hoi').addEventListener('click', function() {
            const modalCauHoiContent = document.getElementById('modal-cau-hoi-content');
            // Hiển thị modal trắng trước
            const modalPreviewCauHoi = new bootstrap.Modal(document.getElementById('preview-cau-hoi-modal'));
            modalPreviewCauHoi.show();
            let luachon = "";
            const dangcauhoi = dangCauHoiSelect.value; //lấy dạng câu hỏi
            console.log(dangcauhoi);
            switch(dangcauhoi){
                case "Trắc nghiệm":{
                    const labels = ['A', 'B', 'C', 'D'];
                    const options = document.querySelectorAll("input.opt-trac-nghiem"); //lấy các lựa chọn
                    const correctAns = document.querySelector("input[name*='correct-index']:checked"); //lấy radio button xác định lựa chọn đúng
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
                    const options = document.querySelectorAll("input[name*= 'opt-nhan-dinh[]'"); //lấy các lựa chọn
                    const correctAns = document.querySelectorAll("input[name*='correct-indexes[]']:checked"); //lấy checkbox xác định lựa chọn đúng
                    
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
                    const dapAnDien = document.querySelector("input[name*='dap-an-dien']");
                    luachon = `<p class="my-1 text-success">
                                <strong>Đáp án: </strong> ${dapAnDien.value}
                                </p>`;
                    break;
                } 
            }
            // console.log(hinhanh);
            modalCauHoiContent.innerHTML = 
            `<div class="card shadow-sm mb-3" style="border-radius: 10px;">
                <div class="card-body p-3">
                    <div class="mb-3">
                        <p class="mb-1" style="text-align: justify;">
                            <strong>Nội dung: </strong> ${quillNoidung.root.innerHTML}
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
                            <strong>Lời giải: </strong> ${quillLoigiai.root.innerHTML.trim() !== ""?quillLoigiai.root.innerHTML : "Không có"}
                        </p>
                    </div>
                </div>
            </div>`;
            MathJax.typesetPromise([modalCauHoiContent]);
        });
    //#endregion

    //#region Logic lưu câu hỏi
        //Gán giá trị từ ô nhập Nội dung câu hỏi và và Lời giải cho thẻ input hidden
        const btnSave = document.getElementById("btn-luu-cau-hoi");
        btnSave.addEventListener('click', function(){
            const inputNoiDungCauHoi = document.getElementById("input-noi-dung-cau-hoi");
            const inputLoiGiai = document.getElementById("input-loi-giai");
            inputNoiDungCauHoi.value = quillNoidung.root.innerHTML;
            inputLoiGiai.value = quillLoigiai.root.innerHTML;
        });

    //#endregion
    // Kiểm tra tệp (Luồng phụ 1)
    // document.querySelectorAll('input[type="file"]').forEach(input => {
    //     input.addEventListener('change', function() {
    //         const file = this.files[0];
    //         const errorArea = this.nextElementSibling;
    //         errorArea.innerText = '';

    //         if (file) {
    //             const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    //             if (!validTypes.includes(file.type)) {
    //                 errorArea.innerText = 'Tệp không đúng định dạng (.jpg, .png, ...)';
    //                 this.value = '';
    //             } else if (file.size > 2 * 1024 * 1024) { // 2MB
    //                 errorArea.innerText = 'Kích thước tệp vượt quá 2MB';
    //                 this.value = '';
    //             }
    //         }
    //     });
    // });

    // Submit và Kiểm tra hợp lệ (Luồng phụ 2)
    // document.getElementById('questionForm').addEventListener('submit', function(e) {
    //     let hasError = false;
    //     document.querySelectorAll('.error-msg').forEach(m => m.innerText = '');

    //     // Lấy dữ liệu từ Quill
    //     const content = quillNoidung.root.innerHTML.trim();
    //     if (content === '<p><br></p>' || content === '') {
    //         document.getElementById('err-noidung').innerText = 'Chưa nhập nội dung câu hỏi';
    //         hasError = true;
    //     }

    //     if (document.getElementById('chuyende').value === '') {
    //         alert('Chưa chọn chuyên đề');
    //         hasError = true;
    //     }

    //     // Kiểm tra đáp án trắc nghiệm
    //     if (dangCauHoiSelect.value === 'trac-nghiem') {
    //         const selected = document.querySelector('input[name="correct_ans"]:checked');
    //         if (!selected) {
    //             document.getElementById('err-options').innerText = 'Chưa chọn đáp án đúng cho trắc nghiệm';
    //             hasError = true;
    //         }
    //     }

    //     if (hasError) {
    //         e.preventDefault();
    //         alert('Vui lòng kiểm tra lại thông tin thiếu!');
    //     }
    // });
});
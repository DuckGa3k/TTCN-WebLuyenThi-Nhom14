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
    const dangCauHoiSelect = document.getElementById('dangcauhoi');
    const dynamic_options_container = document.getElementById('dynamic-options-container');
    function renderOptions() {
        const type = dangCauHoiSelect.value;
        dynamic_options_container.innerHTML = ''; // Clear

        if (type === 'trac-nghiem') {
            dynamic_options_container.innerHTML = `<h5>Các lựa chọn trắc nghiệm</h5>`;
            ['A', 'B', 'C', 'D'].forEach(label => {
                dynamic_options_container.innerHTML += `
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input type="radio" name="correct_ans" value="${label}"> <span class="ms-2">${label}</span>
                        </div>
                        <input type="text" class="form-control" name="opt_${label}" placeholder="Nội dung lựa chọn ${label}">
                    </div>`;
            });
        } else if (type === 'nhan-dinh') {
            dynamic_options_container.innerHTML = `
                <div class="d-flex justify-content-between">
                    <h5>Danh sách nhận định</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addNhanDinh">+ Thêm nhận định</button>
                </div>
                <div id="nhan-dinh-list" class="mt-2">
                    <div class="input-group mb-2 nhandinh-item">
                        <input type="text" class="form-control" name="nhandinh[]" placeholder="Nhập nhận định">
                        <div class="input-group-text">
                            <input type="checkbox" name="is_correct[]"> 
                            <span class="ms-1">Đáp án đúng</span>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-remove-nhandinh">&times;</button>
                    </div>
                </div>`;
            //Xử lý sự kiện bấm nút Thêm nhận định
            document.getElementById('addNhanDinh').addEventListener('click', function() {
                const nhan_dinh_item = document.createElement('div'); //tạo 1 phần tử div có vai trò là nhan_dinh_item
                nhan_dinh_item.className = 'input-group mb-2 nhandinh-item';
                nhan_dinh_item.innerHTML = 
                `<input type="text" class="form-control" name="nhandinh[]" placeholder="Nhập nhận định">
                <div class="input-group-text">
                    <input type="checkbox" name="is_correct[]">
                    <span class="ms-1">Đáp án đúng</span>
                </div>
                <button type="button" class="btn btn-outline-danger btn-remove-nhandinh">&times;</button>`;
                document.getElementById('nhan-dinh-list').appendChild(nhan_dinh_item);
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
                }
            });
        } else if (type === 'dien-dap-an') {
            dynamic_options_container.innerHTML = `
                <h5 class="form-label">Đáp án đúng</h5>
                <input type="text" class="form-control" name="dapan_dien" placeholder="Nhập đáp án">`;
        }
    }
    
    dangCauHoiSelect.addEventListener('change', renderOptions);
    renderOptions(); // Chạy lần đầu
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
  // Khởi tạo Quill
const quill = new Quill('#editor-container', {
theme: 'snow', // Chọn giao diện 'snow'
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

function saveData() {
  // 1. Lấy nội dung dưới dạng HTML
  const htmlContent = quill.root.innerHTML;
  console.log("Dữ liệu HTML:", htmlContent);

  // 2. Lấy nội dung dạng Delta (JSON) - khuyến khích dùng nếu xử lý phức tạp
  const delta = quill.getContents();
  console.log("Dữ liệu JSON:", delta);

}

const ndCauHoiPreview = document.getElementById("nd-cau-hoi-preview");
function preview(){
  const cauHoiContent = quill.root.innerHTML;
  ndCauHoiPreview.innerHTML = cauHoiContent;
  MathJax.typesetPromise([ndCauHoiPreview]);
}
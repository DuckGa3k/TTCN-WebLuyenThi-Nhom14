//window.location.search trả về chuỗi truy vấn từ URL hiện tại của trang
//Ví dụ: https://vidu.php?page=1&something=3 thì kết quả là chuỗi "page=1&something=3"
const urlParams = new URLSearchParams(window.location.search); 
// parseInt chuyển đổi chuỗi thành số, nếu trong chuỗi ko có số nào thì trả về 1
let currentPage = 1; //mặc định ở trang 1
if(urlParams.has('page')){
    currentPage = parseInt(urlParams.get('page'));
    // alert("Trang hiện tại là: " + (currentPage));
}
const paginationItems = document.getElementsByClassName("pagination-item");
// console.log(paginationItems[currentPage-1]); //index bắt đầu từ 0 nên phải trừ đi 1
paginationItems[currentPage-1].classList.remove("border", "border-secondary");
paginationItems[currentPage-1].classList.add("selected-pagination-item");

const maxiumNumOfPaginationItem = paginationItems.length; //số trang tối đa

if(currentPage <= 3){  //nếu người dùng chọn trang từ 1 đến 3
    for(let i = 1; i <= 5; i++){
        paginationItems[i-1].classList.remove("d-none");
        if(i == maxiumNumOfPaginationItem)
            break;
    }
}else if(currentPage >= maxiumNumOfPaginationItem - 2){ //nếu người dùng chọn trang cuối đến 2 trang trước trang cuối
    for(let i = maxiumNumOfPaginationItem - 1; i >= maxiumNumOfPaginationItem - 5; i--){
        paginationItems[i].classList.remove("d-none");
        if(i == 0)
            break;
    }
}
else{
    //Hiển thị 2 Pagination item trước trang đang được chọn và trang đang đc chọn
    for(let i = currentPage-1; i >= currentPage - 3; i--){
        paginationItems[i].classList.remove("d-none");
    }
    //Hiện thị 2 Pagination item sau trang đang được chọn
    for(let i = currentPage; i <= currentPage + 1; i++){
        paginationItems[i].classList.remove("d-none");
    }
}
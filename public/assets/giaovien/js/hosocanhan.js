const btnSave = document.getElementById("btn-save");
if(btnSave){
    btnSave.addEventListener('click', function(e){
        e.preventDefault();
        const form = document.getElementById('form-profile');
        const formData = new FormData(form);
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }
        fetch(WEB_ROOT + "/giaovien/hosocanhan/capnhat", {
            method: "POST", 
            body: formData
        }).then(response=>response.json())
        .then(data=>{
            xoaLoiNhapLieu();
            console.log(data);
            const toastEl = document.getElementById('thongbaoToast');
            const toast = new bootstrap.Toast(toastEl);
            const toastBody = document.querySelector('#thongbaoToast .toast-body');
            if(data.status){
                toastBody.innerHTML = `<i class="fas fa-check-circle me-2" style="color: #28a745;"></i>${data.message}`;
                toast.show();
                //load lại trang sau khi tắt toast 
                toastEl.addEventListener('hidden.bs.toast', function () {
                    location.reload();
                });
            }else{
                toastBody.innerHTML = `<i class="fa-solid fa-circle-exclamation me-2" style="color: red;"></i>${data.message}`;
                toast.show();
                const errorHoTen = document.getElementById('error-ho-ten');
                if(errorHoTen != null && data.errors.hoten != null){
                    errorHoTen.innerHTML = data.errors.hoten;
                }
                const errorGioiTinh = document.getElementById('error-gioi-tinh');
                if(errorGioiTinh != null && data.errors.gioitinh != null){
                    errorGioiTinh.innerHTML = data.errors.gioitinh;
                }
                const errorEmail = document.getElementById('error-email');
                if(errorEmail != null && data.errors.email != null){
                    errorEmail.innerHTML = data.errors.email;
                }
                const errorSDT = document.getElementById('error-sdt');
                if(errorSDT != null && data.errors.sdt != null){
                    errorSDT.innerHTML = data.errors.sdt;
                }
                const errorNgaySinh = document.getElementById('error-ngay-sinh');
                if(errorNgaySinh != null && data.errors.ngaysinh != null){
                    errorNgaySinh.innerHTML = data.errors.ngaysinh;
                }
            }
        })
    })
}
function xoaLoiNhapLieu(){
    const errorHoTen = document.getElementById('error-ho-ten');
    if(errorHoTen != null){
        errorHoTen.innerHTML = "";
    }
    const errorGioiTinh = document.getElementById('error-gioi-tinh');
    if(errorGioiTinh != null){
        errorGioiTinh.innerHTML = "";
    }
    const errorEmail = document.getElementById('error-email');
    if(errorEmail != null){
        errorEmail.innerHTML = "";
    }
    const errorSDT = document.getElementById('error-sdt');
    if(errorSDT != null){
        errorSDT.innerHTML = "";
    }
    const errorNgaySinh = document.getElementById('error-ngay-sinh');
    if(errorNgaySinh != null){
        errorNgaySinh.innerHTML = "";
    }
}

const btnChangePassword = document.getElementById("btn-change-password");
if(btnChangePassword){
    btnChangePassword.addEventListener('click', function(e){
        e.preventDefault();
        const form = document.getElementById('form-doi-mat-khau');
        const formData = new FormData(form);
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }
        fetch(WEB_ROOT + "/giaovien/hosocanhan/doimatkhau", {
            method: "POST", 
            body: formData
        }).then(response=>response.json())
        .then(data=>{
            xoaLoiNhapLieu();
            console.log(data);
            xoaLoiNhapLieuMatKhau();
            const toastEl = document.getElementById('thongbaoToast');
            const toast = new bootstrap.Toast(toastEl);
            const toastBody = document.querySelector('#thongbaoToast .toast-body');
            if(data.status){
                toastBody.innerHTML = `<i class="fas fa-check-circle me-2" style="color: #28a745;"></i>${data.message}`;
                toast.show();
            }else{
                toastBody.innerHTML = `<i class="fa-solid fa-circle-exclamation me-2" style="color: red;"></i>${data.message}`;
                toast.show();
                const errorOldPassword = document.getElementById('error-mat-khau-cu');
                if(errorOldPassword != null && data.errors.mat_khau_cu != null){
                    errorOldPassword.innerHTML = data.errors.mat_khau_cu;
                }
                const errorNewPassword = document.getElementById('error-mat-khau-moi');
                if(errorNewPassword != null && data.errors.mat_khau_moi != null){
                    errorNewPassword.innerHTML = data.errors.mat_khau_moi;
                }
            }
        })
    })
}
function xoaLoiNhapLieuMatKhau(){
    const errorOldPassword = document.getElementById('error-mat-khau-cu');
    if(errorOldPassword != null){
        errorOldPassword.innerHTML = "";
    }
    const errorNewPassword = document.getElementById('error-mat-khau-moi');
    if(errorNewPassword != null){
        errorNewPassword.innerHTML = "";
    }
}
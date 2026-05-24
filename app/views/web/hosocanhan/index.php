<?php
if (!isset($thong_tin_hoc_vien)) {
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
   
}
?>

<div class="container-fluid py-4 px-3">

    <div class="profile-layout">

        <!-- SIDEBAR -->

        <div class="profile-sidebar">

            <div class="profile-menu">

                <a href="#"
                   class="profile-menu-item active"
                   id="btn-ho-so">

                    <i class="fa-solid fa-user"></i>
                    Hồ sơ cá nhân

                </a>

                <a href="#"
                   class="profile-menu-item"
                   id="btn-de-da-lam">

                    <i class="fa-solid fa-file-lines"></i>
                    Đề đã làm

                </a>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="profile-content"
             id="profile-content">

          

        </div>

    </div>

</div>


















<script>

function loadHoSo() {

    fetch("<?= _WEB_ROOT ?>/HoSoCaNhanController/hoSoAJAX")

    .then(response => response.text())

    .then(data => {

        document
        .getElementById("profile-content")
        .innerHTML = data;

        document
        .getElementById("btn-de-da-lam")
        .classList.remove("active");

        document
        .getElementById("btn-ho-so")
        .classList.add("active");

    });

}

function loadDeDaLam() {

    fetch("<?= _WEB_ROOT ?>/HoSoCaNhanController/deDaLamAJAX")

    .then(response => response.text())

    .then(data => {

        document
        .getElementById("profile-content")
        .innerHTML = data;

        document
        .getElementById("btn-ho-so")
        .classList.remove("active");

        document
        .getElementById("btn-de-da-lam")
        .classList.add("active");

    });

}


/* CLICK MENU */

document
.getElementById("btn-ho-so")
.addEventListener("click", function(e){

    e.preventDefault();

    loadHoSo();

});


document
.getElementById("btn-de-da-lam")
.addEventListener("click", function(e){

    e.preventDefault();

    loadDeDaLam();

});


/* LOAD MẶC ĐỊNH KHI VỪA MỞ TRANG */

window.addEventListener("DOMContentLoaded", function () {

    loadHoSo();

});

</script>
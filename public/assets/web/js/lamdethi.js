document.addEventListener("DOMContentLoaded", function () {

    const buttons = document.querySelectorAll(".question-number");

    buttons.forEach(button => {

        button.addEventListener("click", function () {

            const questionNumber = this.dataset.question;

            const target = document.getElementById(
                "question-" + questionNumber
            );

            if(target){

                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

            }

        });

    });

});
// =========================
// TIMER COUNTDOWN
// =========================

const timerElement =
    document.getElementById('timer');

const timerBox =
    document.getElementById('timer');
    
const thoiGianLam =
    parseInt(
        document.getElementById('thoiGianLam').value
    );

let timeLeft = thoiGianLam;

function updateTimer()
{
    const hours =
        Math.floor(timeLeft / 3600);

    const minutes =
        Math.floor((timeLeft % 3600) / 60);

    const seconds =
        timeLeft % 60;

    timerElement.innerText =
        String(hours).padStart(2, '0')
        + ':'
        + String(minutes).padStart(2, '0')
        + ':'
        + String(seconds).padStart(2, '0');

    /*
    =========================
    WARNING
    =========================
    */

    if (timeLeft <= 300)
    {
        timerBox.classList.add('warning');
    }

    /*
    =========================
    DANGER
    =========================
    */

    if (timeLeft <= 60)
    {
        timerBox.classList.remove('warning');

        timerBox.classList.add('danger');
    }

    /*
    =========================
    HẾT GIỜ
    =========================
    */

    if (timeLeft <= 0)
    {
        clearInterval(timerInterval);

        alert('Đã hết thời gian làm bài!');

        document
            .querySelector('.exam-form')
            .submit();
    }

    timeLeft--;
}

updateTimer();

const timerInterval =
    setInterval(updateTimer, 1000);


// danh sách câu hỏi
const answers = document.querySelectorAll(
    'input[type="radio"], input[type="checkbox"]'
);

answers.forEach(answer => {

    answer.addEventListener('change', function () {

        const questionId =
            this.closest('.question-item')
                .dataset.question;

        const questionButton =
            document.querySelector(
                `.question-number[data-question="${questionId}"]`
            );

        questionButton.classList.add('answered');
    });

});

// =========================
// ĐỔI MÀU KHI ĐÃ LÀM
// =========================

const allInputs =
    document.querySelectorAll(
        'input[type="radio"], input[type="text"]'
    );

allInputs.forEach((input) => {

    input.addEventListener('change', function () {

        // lấy card câu hỏi
        const questionCard =
            this.closest('.question-card');

        // lấy id câu
        const questionId =
            questionCard.id.replace('question-', '');

        // lấy nút sidebar
        const questionButton =
            document.querySelector(
                `.question-number[data-question="${questionId}"]`
            );

        // thêm màu xanh
        questionButton.classList.add('answered');
    });
});



// =========================
// REVIEW QUESTION
// =========================

const reviewCheckboxes =
    document.querySelectorAll('.review-checkbox');

reviewCheckboxes.forEach((checkbox) => {

    checkbox.addEventListener('change', function () {

        // lấy card câu hỏi
        const questionCard =
            this.closest('.question-card');

        // lấy id question
        const questionId =
            questionCard.id.replace('question-', '');

        // lấy button sidebar
        const questionButton =
            document.querySelector(
                `.question-number[data-question="${questionId}"]`
            );

        // checked
        if (this.checked) {

            // thêm màu tím
            questionButton.classList.add('review');

        } else {

            // bỏ màu tím
            questionButton.classList.remove('review');
        }
    });
});
//Xác nhận nộp bài
document.querySelector('form')
.addEventListener('submit', function (e) {

    const confirmSubmit =
        confirm('Bạn có chắc muốn nộp bài?');

    if (!confirmSubmit) {

        e.preventDefault();
    }
});
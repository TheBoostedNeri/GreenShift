document.addEventListener('DOMContentLoaded', () => {
    const monthYearElement = document.getElementById('monthYear');
    const datesElement = document.getElementById('dates');
    const prevButton = document.getElementById('prevButton');
    const nextButton = document.getElementById('nextButton');

    let currentDate = new Date();

    const updateCalendar = () => {
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth();

        const firstDay = new Date(currentYear, currentMonth, 1);
        const lastDay = new Date(currentYear, currentMonth + 1, 0);

        const totalDays = lastDay.getDate();
        const firstDayIndex = (firstDay.getDay() + 6) % 7; // Monday start
        const lastDayIndex = lastDay.getDay();

        const monthYearString = currentDate.toLocaleString('default', {
            month: 'long',
            year: 'numeric'
        });

        monthYearElement.textContent = monthYearString;

        let datesHTML = '';

        for (let i = firstDayIndex; i > 0; i--) {
            const prevDate = new Date(currentYear, currentMonth, 0 - i + 1);
            datesHTML += `<div class="date inactive">${prevDate.getDate()}</div>`;
        }

        for (let i = 1; i <= totalDays; i++) {
            const date = new Date(currentYear, currentMonth, i);
            const isToday = date.toDateString() === new Date().toDateString();
            datesHTML += `<div class="date ${isToday ? 'active' : ''}">${i}</div>`;
        }

        for (let i = 1; i <= (7 - lastDayIndex) % 7; i++) {
            const nextDate = new Date(currentYear, currentMonth + 1, i);
            datesHTML += `<div class="date inactive">${nextDate.getDate()}</div>`;
        }

        datesElement.innerHTML = datesHTML;
    };



    prevButton.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        updateCalendar();
    });

    nextButton.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        updateCalendar();
    });

    updateCalendar();

    let activeLessonId = null;
let activeLessonDate = null;

function openLessonModal(lessonId, lessonDate) {
    activeLessonId = lessonId;
    activeLessonDate = lessonDate;

    document.getElementById("LessonModal").style.display = "flex";
    document.getElementById("lessonTitle").textContent =
        "Lesson on " + new Date(lessonDate).toLocaleString();

    const hoursDiff =
        (new Date(lessonDate) - new Date()) / 36e5;

    const cancelBtn = document.getElementById("cancelLessonBtn");
    const changeBtn = document.getElementById("changeLessonBtn");

    if (hoursDiff < 24) {
        cancelBtn.disabled = true;
        changeBtn.disabled = true;
        document.getElementById("lessonFeedback").textContent =
            "This lesson can no longer be changed or cancelled (less than 24 hours).";
    } else {
        cancelBtn.disabled = false;
        changeBtn.disabled = false;
        document.getElementById("lessonFeedback").textContent = "";
    }

    cancelBtn.onclick = cancelLesson;
}

function cancelLesson() {
    fetch("./php/lessonActions.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `action=cancel&lessonId=${activeLessonId}`
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("lessonFeedback").textContent = data.message;
        if (data.success) setTimeout(() => location.reload(), 1500);
    });
}

function closeLessonModal() {
    document.getElementById("LessonModal").style.display = "none";
}

});

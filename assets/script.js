// Timer + Auto Submit System

let totalTime = window.testDuration ?? 60; // seconds (default 1 min)
let timeLeft = totalTime;

const timerFill = document.querySelector(".timer-fill");

function updateTimer() {
    timeLeft--;

    let percent = (timeLeft / totalTime) * 100;
    if (timerFill) timerFill.style.width = percent + "%";

    if (timeLeft <= 0) {
        document.getElementById("testForm").submit();
    }
}

setInterval(updateTimer, 1000);

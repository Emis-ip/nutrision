// Live clock shown in <span id="span">
const clock = document.getElementById("span");
 
function updateClock() {
    clock.textContent = new Date().toLocaleTimeString("en-GB"); // 24-hour HH:MM:SS
}
 
updateClock();                  // show the time straight away
setInterval(updateClock, 1000); // then update every second
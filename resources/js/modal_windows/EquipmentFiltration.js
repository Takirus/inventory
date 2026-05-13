document.addEventListener('DOMContentLoaded', () => {
const modal = document.getElementById("modal");
const openBtn = document.getElementById("openWindow");
const closeBtn = document.getElementById("closeWindow");

openBtn.onclick = () => {
    modal.style.display = "block";
};

closeBtn.onclick = () => {
    modal.style.display = "none";
};

window.onclick = (e) => {
    if (e.target === modal) {
        modal.style.display = "none";
    }
}});

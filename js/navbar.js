const menuOpen = document.getElementById("menuOpen");
const menuClose = document.getElementById("menuClose");
const mainNav = document.getElementById("mainNav");
const navOverlay = document.getElementById("navOverlay");

menuOpen.addEventListener("click", () => {
    mainNav.classList.add("active");
    navOverlay.classList.add("active");

    menuOpen.style.display = "none";
    menuClose.style.display = "block";
});

menuClose.addEventListener("click", () => {
    mainNav.classList.remove("active");
    navOverlay.classList.remove("active");

    menuClose.style.display = "none";
    menuOpen.style.display = "block";
});

navOverlay.addEventListener("click", () => {
    mainNav.classList.remove("active");
    navOverlay.classList.remove("active");

    menuClose.style.display = "none";
    menuOpen.style.display = "block";
});
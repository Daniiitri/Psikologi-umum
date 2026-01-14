document.addEventListener("DOMContentLoaded", function () {
    const popup = document.getElementById("landingPopup");

    if (!sessionStorage.getItem("landingPopupShown")) {
        popup.style.display = "flex"; // ⬅️ TAMPILKAN
        sessionStorage.setItem("landingPopupShown", "true");
    }
});

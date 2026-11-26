const themeButton = document.getElementById("themeButton");

function showTheme() {
    const darkModeIsOn = localStorage.getItem("theme") === "dark";
    document.body.classList.toggle("dark-mode", darkModeIsOn);

    if (themeButton) {
        themeButton.textContent = darkModeIsOn ? "Light mode" : "Dark mode";
    }
}

if (themeButton) {
    themeButton.addEventListener("click", function () {
        const nextTheme = document.body.classList.contains("dark-mode")
            ? "light"
            : "dark";

        localStorage.setItem("theme", nextTheme);
        showTheme();
    });
}

showTheme();
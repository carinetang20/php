function applyTheme(theme, persist){
    document.body.classList.remove("dark-theme","light-theme");
    document.body.classList.add(theme);
    localStorage.setItem("theme", theme);

    const icon = document.getElementById("themeIcon");
    if(icon){
        icon.className = theme === "dark-theme"
            ? "bi bi-moon-stars-fill"
            : "bi bi-sun-fill";
    }

    if (persist) {
        const dbValue = theme === "light-theme" ? "light" : "dark";
        fetch("../includes/save_theme.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "value=" + encodeURIComponent(dbValue),
            credentials: "same-origin"
        }).catch(function () {});
    }
}

function toggleTheme(){
    let current = localStorage.getItem("theme") || "dark-theme";
    let next = current === "dark-theme" ? "light-theme" : "dark-theme";
    applyTheme(next, true);
}

document.addEventListener("DOMContentLoaded", () => {
    const serverTheme = document.body.classList.contains("light-theme")
        ? "light-theme"
        : "dark-theme";
    const stored = localStorage.getItem("theme");

    if (!stored || stored !== serverTheme) {
        applyTheme(serverTheme, false);
        return;
    }

    applyTheme(stored, false);
});

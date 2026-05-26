function applyTheme(theme){
    document.body.classList.remove("dark-theme","light-theme");
    document.body.classList.add(theme);
    localStorage.setItem("theme", theme);

    const icon = document.getElementById("themeIcon");
    if(icon){
        icon.className = theme === "dark-theme"
            ? "bi bi-moon-stars-fill"
            : "bi bi-sun-fill";
    }
}

function toggleTheme(){
    let current = localStorage.getItem("theme") || "dark-theme";
    let next = current === "dark-theme" ? "light-theme" : "dark-theme";
    applyTheme(next);
}

document.addEventListener("DOMContentLoaded", () => {
    applyTheme(localStorage.getItem("theme") || "dark-theme");
});
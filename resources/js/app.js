const themeToggle = document.getElementById("theme-toggle");
const html = document.documentElement;

// Load saved theme
const savedTheme = localStorage.getItem("theme") || "light";

html.setAttribute("data-theme", savedTheme);
themeToggle.checked = savedTheme === "black";

// Toggle theme
themeToggle.addEventListener("change", function () {
    const theme = this.checked ? "black" : "light";

    html.setAttribute("data-theme", theme);

    localStorage.setItem("theme", theme);
});

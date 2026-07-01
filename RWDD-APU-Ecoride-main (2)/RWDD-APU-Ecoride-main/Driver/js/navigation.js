// When document is Fully Loaded, run the code
document.addEventListener("DOMContentLoaded", () => {
    // 1. Get the current page URL path (e.g., "driver_1Dashboard.php")
    const currentPage = window.location.pathname.split("/").pop();

    // 2. Select all links inside your navigation container
    const navLinks = document.querySelectorAll(".links-container a");

    // 3. Loop through links and compare
    navLinks.forEach(link => {
        // Get the filename from the href (example: "driver_4Profile.php")
        const linkPage = link.getAttribute("href");

        if (linkPage === currentPage) {
            link.classList.add("active");
        }
    });
});






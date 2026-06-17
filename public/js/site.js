document.addEventListener("DOMContentLoaded", function () {
    // Mobile menu toggle
    var menuToggle = document.getElementById("menuToggle");
    var siteNav = document.getElementById("siteNav");
    if (menuToggle && siteNav) {
        menuToggle.addEventListener("click", function () {
            siteNav.classList.toggle("active");
            var expanded = menuToggle.getAttribute("aria-expanded") === "true";
            menuToggle.setAttribute("aria-expanded", !expanded);
        });
    }

    // Services load more
    var toggleButton = document.getElementById("servicesToggle");
    if (!toggleButton) {
        return;
    }

    var hiddenCards = document.querySelectorAll("[data-service-hidden='true']");
    toggleButton.addEventListener("click", function () {
        hiddenCards.forEach(function (card) {
            card.classList.remove("service-card-hidden");
            card.classList.add("service-card-revealed");
        });

        toggleButton.style.display = "none";
    });
});

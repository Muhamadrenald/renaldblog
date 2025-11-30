import "./bootstrap";
import Alpine from "alpinejs";
import "flowbite";

// Initialize Alpine
window.Alpine = Alpine;
Alpine.start();

// Initialize Flowbite after DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    // Flowbite auto-initializes, but we ensure it runs
    if (typeof initFlowbite !== "undefined") {
        initFlowbite();
    }

    // Manual handler for dynamic dropdowns (untuk ID dinamis di loop)
    initDynamicDropdowns();
});

// Function untuk handle dropdown dengan ID dinamis
function initDynamicDropdowns() {
    const dropdownButtons = document.querySelectorAll("[data-dropdown-toggle]");

    dropdownButtons.forEach((button) => {
        // Remove existing listeners to prevent duplicates
        button.replaceWith(button.cloneNode(true));
    });

    // Re-query after cloning
    document.querySelectorAll("[data-dropdown-toggle]").forEach((button) => {
        button.addEventListener("click", function (event) {
            event.stopPropagation();

            const dropdownId = this.getAttribute("data-dropdown-toggle");
            const dropdown = document.getElementById(dropdownId);

            if (!dropdown) return;

            // Close all other dropdowns
            document.querySelectorAll('[id$="-dropdown"]').forEach((menu) => {
                if (menu.id !== dropdownId) {
                    menu.classList.add("hidden");
                }
            });

            // Toggle current dropdown
            dropdown.classList.toggle("hidden");
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        if (
            !event.target.closest("[data-dropdown-toggle]") &&
            !event.target.closest('[id$="-dropdown"]')
        ) {
            document
                .querySelectorAll('[id$="-dropdown"]')
                .forEach((dropdown) => {
                    dropdown.classList.add("hidden");
                });
        }
    });
}

// Export function untuk re-initialize jika diperlukan (misalnya setelah AJAX load)
window.initDynamicDropdowns = initDynamicDropdowns;

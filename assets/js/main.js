document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");
    const searchForm = document.getElementById("searchForm");

    if (searchInput && searchForm) {
        searchInput.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                searchInput.value = "";
                searchForm.submit();
            }
        });
    }

    const deleteButtons = document.querySelectorAll(".delete-btn");
    deleteButtons.forEach((button) => {
        button.addEventListener("click", (event) => {
            const title = button.getAttribute("data-title") || "this book";
            const isConfirmed = window.confirm(`Are you sure you want to delete "${title}"?`);
            if (!isConfirmed) {
                event.preventDefault();
            }
        });
    });

    const clickableCards = document.querySelectorAll(".clickable-card");
    clickableCards.forEach((card) => {
        const openDetailPage = () => {
            const href = card.getAttribute("data-href");
            if (href) {
                window.location.href = href;
            }
        };

        card.addEventListener("click", (event) => {
            if (event.target.closest("a, button, form, input, textarea, select")) {
                return;
            }
            openDetailPage();
        });

        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                openDetailPage();
            }
        });
    });
});

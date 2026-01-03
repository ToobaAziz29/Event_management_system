document.addEventListener("DOMContentLoaded", function() {

    // ===============================
    // 1️⃣ Event Filtering (Home Page)
    // ===============================
    const categoryInput = document.getElementById("search-category");
    const dateInput = document.getElementById("search-date");
    const eventCards = document.querySelectorAll(".event-card");

    if(categoryInput && dateInput) {
        function filterEvents() {
            const categoryValue = categoryInput.value.toLowerCase();
            const dateValue = dateInput.value;

            eventCards.forEach(card => {
                const cardCategory = card.dataset.category.toLowerCase();
                let cardDate = "";

                card.querySelectorAll("p").forEach(p => {
                    if (p.textContent.startsWith("Date:")) {
                        cardDate = p.textContent.replace("Date:", "").trim();
                    }
                });

                let show = true;
                if (categoryValue && !cardCategory.includes(categoryValue)) show = false;
                if (dateValue && cardDate !== dateValue) show = false;

                card.style.display = show ? "block" : "none";
            });
        }

        categoryInput.addEventListener("input", filterEvents);
        dateInput.addEventListener("change", filterEvents);
    }

    // ===============================
    // 2️⃣ Registration Form Validation
    // ===============================
    const registrationForm = document.getElementById("registration-form");
    if(registrationForm) {
        registrationForm.addEventListener("submit", function(e) {
            const nameInput = document.getElementById("name");
            const emailInput = document.getElementById("email");

            if(!nameInput.value.trim()) {
                alert("Please enter your name.");
                e.preventDefault();
                return;
            }

            if(!emailInput.value.trim()) {
                alert("Please enter your email.");
                e.preventDefault();
                return;
            }

            // Simple email validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailPattern.test(emailInput.value)) {
                alert("Please enter a valid email address.");
                e.preventDefault();
                return;
            }
        });
    }

    // ===============================
    // 3️⃣ Modal Popup for Event Details (Optional)
    // ===============================
    const modal = document.getElementById("event-modal");
    const modalTitle = document.getElementById("modal-title");
    const modalContent = document.getElementById("modal-content");
    const modalClose = document.getElementById("modal-close");

    if(modal && modalClose) {
        eventCards.forEach(card => {
            card.addEventListener("click", function(e) {
                // Avoid triggering when clicking the register button
                if(e.target.classList.contains("register-btn")) return;

                modalTitle.textContent = card.querySelector("h2").textContent;
                modalContent.innerHTML = card.querySelectorAll("p")
                                           ? Array.from(card.querySelectorAll("p")).map(p => p.outerHTML).join("")
                                           : "";
                modal.style.display = "flex";
            });
        });

        modalClose.addEventListener("click", function() {
            modal.style.display = "none";
        });

        // Close modal on click outside content
        window.addEventListener("click", function(e) {
            if(e.target === modal) modal.style.display = "none";
        });
    }

});

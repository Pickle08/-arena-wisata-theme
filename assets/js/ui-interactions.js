(() => {
    "use strict";

    // Mobile menu toggle
    const header = document.getElementById("site-header");
    const toggle = header ? header.querySelector(".site-header__toggle") : null;

    if (header && toggle) {
        const setOpen = (open) => {
            header.classList.toggle("is-open", open);
            toggle.setAttribute("aria-expanded", String(open));
        };

        toggle.addEventListener("click", () =>
            setOpen(!header.classList.contains("is-open")),
        );

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && header.classList.contains("is-open")) {
                setOpen(false);
                toggle.focus();
            }
        });
    }
    // Catalog: submit the filter form as soon as a dropdown changes
    document.querySelectorAll("select[data-autosubmit]").forEach((select) => {
        select.addEventListener("change", () => {
            if (select.form) {
                select.form.submit();
            }
        });
    });
})();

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

    // Accordion
    document.querySelectorAll("[data-accordion]").forEach((root) => {
        root.querySelectorAll(".accordion__trigger").forEach((btn) => {
            btn.addEventListener("click", () => {
                const item = btn.closest(".accordion__item");
                const open = !item.classList.contains("is-open");
                item.classList.toggle("is-open", open);
                btn.setAttribute("aria-expanded", String(open));
            });
        });
    });

    // Anchor nav: highlight the section currently in view
    const navLinks = document.querySelectorAll('.anchor-nav a[href^="#"]');
    if (navLinks.length && "IntersectionObserver" in window) {
        const targets = new Map();
        navLinks.forEach((a) => {
            const section = document.getElementById(a.hash.slice(1));
            if (section) {
                targets.set(section, a);
            }
        });

        const setActive = (link) => {
            navLinks.forEach((a) => {
                const on = a === link;
                a.classList.toggle("is-active", on);
                if (on) {
                    a.setAttribute("aria-current", "true");
                } else {
                    a.removeAttribute("aria-current");
                }
            });
        };

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        setActive(targets.get(entry.target));
                    }
                });
            },
            { rootMargin: "-35% 0px -55% 0px" },
        );

        targets.forEach((_, section) => observer.observe(section));
    }
})();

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

    // Multi-step registration form (client side; submit is wired to the backend later)
    const form = document.querySelector("[data-multistep]");
    if (form) {
        const steps = Array.from(form.querySelectorAll("[data-step]"));
        const last = steps.length - 1;
        const btnPrev = form.querySelector("[data-prev]");
        const btnNext = form.querySelector("[data-next]");
        const btnSubmit = form.querySelector("[data-submit]");
        const segs = document.querySelectorAll(".progress__seg");
        const textEl = document.querySelector("[data-progress-text]");
        const nameEl = document.querySelector("[data-progress-name]");
        const summary = form.querySelector("[data-summary]");
        let current = 0;

        const phoneOk = (v) =>
            /^(\+62|62|0)8\d{7,12}$/.test(v.replace(/[\s-]/g, ""));

        const getError = (field) => {
            const v = field.value.trim();
            const label = field.dataset.label || "Kolom ini";

            if (field.required && v === "") {
                return `${label} wajib diisi.`;
            }
            if (v === "") {
                return "";
            }
            if (field.type === "email" && field.validity.typeMismatch) {
                return "Format email tidak valid. Contoh: nama@perusahaan.com";
            }
            if (field.dataset.validate === "phone" && !phoneOk(v)) {
                return "Nomor WhatsApp tidak valid. Contoh: 081234567890";
            }
            if (field.type === "number") {
                if (field.validity.badInput || field.validity.stepMismatch) {
                    return `${label} harus berupa bilangan bulat.`;
                }
                if (
                    field.validity.rangeUnderflow ||
                    field.validity.rangeOverflow
                ) {
                    return `${label} harus antara ${field.min} dan ${field.max}.`;
                }
            }
            if (field.type === "date" && field.validity.rangeUnderflow) {
                return "Tanggal tidak boleh sebelum hari ini.";
            }
            return "";
        };

        const setError = (field, message) => {
            const wrap = field.closest(".field");
            const out = document.getElementById(`${field.id}-error`);
            if (out) {
                out.textContent = message;
                out.hidden = message === "";
            }
            field.setAttribute("aria-invalid", message ? "true" : "false");
            if (wrap) {
                wrap.classList.toggle("is-invalid", message !== "");
            }
        };

        const shake = (field) => {
            const wrap = field.closest(".field");
            if (!wrap) {
                return;
            }
            wrap.classList.remove("is-shaking");
            void wrap.offsetWidth; // restart the animation
            wrap.classList.add("is-shaking");
            wrap.addEventListener(
                "animationend",
                () => wrap.classList.remove("is-shaking"),
                { once: true },
            );
        };

        // Returns the first invalid field of a step (or null). Shows every error in that step.
        const validateStep = (index) => {
            let firstBad = null;
            steps[index]
                .querySelectorAll("input, select, textarea")
                .forEach((field) => {
                    const msg = getError(field);
                    setError(field, msg);
                    if (msg) {
                        shake(field);
                        if (!firstBad) {
                            firstBad = field;
                        }
                    }
                });
            return firstBad;
        };

        // Clear/refresh an error while the user fixes the field
        form.addEventListener("input", (e) => {
            const field = e.target;
            if (
                field.getAttribute &&
                field.getAttribute("aria-invalid") === "true"
            ) {
                setError(field, getError(field));
            }
        });

        const buildSummary = () => {
            summary.textContent = "";
            form.querySelectorAll("[data-label]").forEach((f) => {
                let val = f.value.trim();
                if (f.tagName === "SELECT") {
                    val = f.value === "" ? "" : f.options[f.selectedIndex].text;
                }
                if (f.type === "date" && val) {
                    val = new Date(`${val}T00:00:00`).toLocaleDateString(
                        "id-ID",
                        { day: "numeric", month: "long", year: "numeric" },
                    );
                }
                const dt = document.createElement("dt");
                const dd = document.createElement("dd");
                dt.textContent = f.dataset.label;
                dd.textContent = val || "-"; // textContent: user input is never parsed as HTML
                summary.append(dt, dd);
            });
        };

        const goTo = (index, direction, focusField) => {
            steps[current].hidden = true;
            current = index;

            const step = steps[current];
            step.classList.remove("is-in-forward", "is-in-back");
            step.classList.add(
                direction === "back" ? "is-in-back" : "is-in-forward",
            );
            step.hidden = false;

            segs.forEach((seg, i) =>
                seg.classList.toggle("is-done", i <= current),
            );
            textEl.textContent = `Langkah ${current + 1} dari ${steps.length}`;
            nameEl.textContent = step.dataset.name;

            btnPrev.hidden = current === 0;
            btnNext.hidden = current === last;
            btnSubmit.hidden = current !== last;

            if (current === last) {
                buildSummary();
            }

            (focusField || step.querySelector(".step__title")).focus({
                preventScroll: false,
            });
        };

        const alertBox = document.querySelector("[data-form-alert]");
        let sending = false;

        const showAlert = (type, message) => {
            alertBox.className = `form-alert form-alert--${type}`;
            alertBox.textContent = message;
            alertBox.hidden = false;
            alertBox.scrollIntoView({ behavior: "smooth", block: "center" });
        };

        const stepOf = (field) => steps.findIndex((s) => s.contains(field));

        const sendForm = async () => {
            if (sending) {
                return;
            }
            sending = true;
            const label = btnSubmit.textContent;
            btnSubmit.disabled = true;
            btnSubmit.textContent = "Mengirim...";
            alertBox.hidden = true;

            try {
                const res = await fetch(form.getAttribute("action"), {
                    method: "POST",
                    body: new FormData(form),
                    headers: {
                        "X-Requested-With": "fetch",
                        Accept: "application/json",
                    },
                    credentials: "same-origin",
                });
                const data = await res.json();

                if (data.success) {
                    form.reset();
                    form.querySelectorAll("[data-label]").forEach((f) =>
                        setError(f, ""),
                    );
                    goTo(0, "back");
                    showAlert("success", data.message);
                    return;
                }

                // Server-side field errors: show them and jump to the first bad field
                let firstBad = null;
                Object.entries(data.errors || {}).forEach(([id, msg]) => {
                    const field = document.getElementById(id);
                    if (field) {
                        setError(field, msg);
                        shake(field);
                        firstBad = firstBad || field;
                    }
                });
                showAlert(
                    "error",
                    data.message || "Terjadi kesalahan. Silakan coba lagi.",
                );
                if (firstBad) {
                    goTo(stepOf(firstBad), "back", firstBad);
                }
            } catch (err) {
                showAlert(
                    "error",
                    "Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.",
                );
            } finally {
                sending = false;
                btnSubmit.disabled = false;
                btnSubmit.textContent = label;
            }
        };

        btnPrev.addEventListener("click", () => goTo(current - 1, "back"));

        form.addEventListener("submit", (e) => {
            e.preventDefault();

            if (current < last) {
                const bad = validateStep(current);
                if (bad) {
                    bad.focus();
                    return;
                }
                goTo(current + 1, "forward");
                return;
            }

            for (let i = 0; i <= last; i++) {
                const bad = validateStep(i);
                if (bad) {
                    if (i === current) {
                        bad.focus();
                    } else {
                        goTo(i, "back", bad);
                    }
                    return;
                }
            }

            sendForm();
        });

        btnNext.addEventListener("click", () => form.requestSubmit());
    }

    // Scroll reveal with stagger
    document
        .querySelectorAll(
            ".detail-section, .related__title, .catalog-section__title",
        )
        .forEach((el) => el.classList.add("reveal"));

    const revealEls = document.querySelectorAll(".reveal");
    if (revealEls.length) {
        if (!("IntersectionObserver" in window)) {
            revealEls.forEach((el) => el.classList.add("is-visible"));
        } else {
            const io = new IntersectionObserver(
                (entries) => {
                    let n = 0; // position within this batch -> stagger
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) {
                            return;
                        }
                        entry.target.style.setProperty(
                            "--reveal-delay",
                            `${Math.min(n, 6) * 70}ms`,
                        );
                        entry.target.classList.add("is-visible");
                        io.unobserve(entry.target);
                        n++;
                    });
                },
                { threshold: 0.12, rootMargin: "0px 0px -40px 0px" },
            );
            revealEls.forEach((el) => io.observe(el));
        }
    }
})();

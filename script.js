document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("eduForm");
    if (!form) return;

    const nameInput = document.getElementById("name");
    const usnInput = document.getElementById("usn");
    const dobInput = document.getElementById("dob");
    const emailInput = document.getElementById("email");
    const mobileInput = document.getElementById("mobile");
    const addressInput = document.getElementById("address");
    const courseSelect = document.getElementById("course");
    const semSelect = document.getElementById("semester");
    const skillChecks = document.querySelectorAll('input[name="skills[]"]');

    const setErr = (id, msg) => {
        document.getElementById("err-" + id).textContent = msg;
    };

    const updatePreview = () => {
        const nameVal = nameInput.value.trim();
        const usnVal = usnInput.value.trim().toUpperCase();
        const words = nameVal.split(/\s+/).filter(Boolean);
        const initials = words.length
            ? (words[0][0] + (words[1]?.[0] || "")).toUpperCase()
            : "ST";

        document.getElementById("prevAvatar").textContent = initials;
        document.getElementById("prevName").textContent = nameVal || "Student Name";
        document.getElementById("prevUsn").textContent = "USN: " + (usnVal || "—");
        document.getElementById("prevCourse").textContent = courseSelect.value || "—";
        document.getElementById("prevSem").textContent = semSelect.value || "—";

        const skillsBox = document.getElementById("prevSkills");
        const picked = [...skillChecks].filter(c => c.checked).map(c => c.value);
        skillsBox.innerHTML = picked.length
            ? picked.map(s => `<span class="tag">${s}</span>`).join("")
            : `<span class="tag muted">Select tracks</span>`;
    };

    addressInput.addEventListener("input", () => {
        document.getElementById("addrCounter").textContent =
            `${addressInput.value.length} / 150`;
    });

    usnInput.addEventListener("input", () => {
        usnInput.value = usnInput.value.toUpperCase();
        updatePreview();
    });

    [nameInput, courseSelect, semSelect].forEach(el =>
        el.addEventListener("input", updatePreview)
    );
    skillChecks.forEach(c => c.addEventListener("change", updatePreview));

    form.addEventListener("submit", (e) => {
        let valid = true;
        ["name", "usn", "dob", "gender", "email", "mobile", "address", "course", "semester"]
            .forEach(id => setErr(id, ""));

        if (nameInput.value.trim().length < 2) {
            setErr("name", "Enter your full name.");
            valid = false;
        }
        if (!/^[A-Z0-9]{6,12}$/.test(usnInput.value.trim())) {
            setErr("usn", "Use 6–12 alphanumeric characters.");
            valid = false;
        }
        if (!dobInput.value) {
            setErr("dob", "Select your date of birth.");
            valid = false;
        }
        if (!document.querySelector('input[name="gender"]:checked')) {
            setErr("gender", "Select gender.");
            valid = false;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
            setErr("email", "Enter a valid email address.");
            valid = false;
        }
        if (!/^[0-9]{10}$/.test(mobileInput.value.trim())) {
            setErr("mobile", "Enter a 10-digit mobile number.");
            valid = false;
        }
        if (addressInput.value.trim().length < 5) {
            setErr("address", "Enter a complete address.");
            valid = false;
        }
        if (!courseSelect.value) {
            setErr("course", "Select your branch.");
            valid = false;
        }
        if (!semSelect.value) {
            setErr("semester", "Select your semester.");
            valid = false;
        }

        if (!valid) e.preventDefault();
    });

    form.addEventListener("reset", () => {
        setTimeout(() => {
            ["name", "usn", "dob", "gender", "email", "mobile", "address", "course", "semester"]
                .forEach(id => setErr(id, ""));
            document.getElementById("addrCounter").textContent = "0 / 150";
            updatePreview();
        }, 0);
    });
});

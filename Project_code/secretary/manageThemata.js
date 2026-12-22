// manageThemata.js
document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.querySelector(".navbar");
    const content = document.getElementById("content");
    const modal = document.getElementById("infoModal");
    const modalBody = document.getElementById("modal-body");

    // =====================
    // Generic sendRequest
    // =====================
    function sendRequest(url, formData, callback) {
        const xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState === 4 && this.status === 200) {
                if (callback) callback(this.responseText);
            }
        };
        xhttp.open("POST", url, true);
        xhttp.send(formData);
    }

    // =====================
    // Load themata table
    // =====================
    const themataBtn = document.querySelector(".nav-btn[data-section='themata']");
    if (themataBtn) {
        themataBtn.addEventListener("click", e => {
            e.preventDefault();
            sendRequest("getThemata.php", new FormData(), (response) => {
                content.innerHTML = response;
            });
            navbar.classList.remove("active");
        });
    }

    // =====================
    // Event delegation for all themata actions
    // =====================
    document.body.addEventListener("click", (e) => {
        const target = e.target;

        // ---------- Show thema info ----------
        if (target.classList.contains("info-btn") && !target.classList.contains("katap-btn") && !target.classList.contains("complete-btn")) {
            const themaId = target.dataset.id;
            if (!themaId) return;

            const fd = new FormData();
            fd.append("thema_id", themaId);

            sendRequest("getThemaInfo.php", fd, (response) => {
                openModal(response);
            });
        }

        // ---------- Manage button ----------
        if (target.classList.contains("manage-btn")) {
            const themaId = target.dataset.id;
            const status = target.dataset.status;

            if (!content) return;

            content.innerHTML = `
                <h2>Διαχείριση Θέματος</h2>
                <div id="manageContent"></div>
            `;
            const manageContent = document.getElementById("manageContent");

            if (status === "energi") {
                manageContent.innerHTML = `
                    <button class="info-btn katap-btn" data-id="${themaId}">Καταχώρηση ΑΠ</button>
                    <button class="delete-btn cancel-btn" data-id="${themaId}">Ακύρωση ανάθεσης</button>
                `;
            } else if (status === "ypo_ejetash") {
                manageContent.innerHTML = `
                    <button class="info-btn complete-btn" data-action="complete" data-id="${themaId}">Μετάβαση σε περατωμένη</button>
                `;
            } else {
                manageContent.innerHTML = `<p>Δεν υπάρχουν διαθέσιμες ενέργειες για το status: ${status}</p>`;
            }

            content.scrollIntoView({ behavior: "smooth" });
        }

        // ---------- Καταχώρηση ΑΠ ----------
        if (target.classList.contains("katap-btn")) {
            const themaId = target.dataset.id;
            const secretaryId = localStorage.getItem("userId");
            if (!secretaryId) {
                alert("Σφάλμα: Δεν βρέθηκε ο γραμματέας.");
                return;
            }

            const fd = new FormData();
            fd.append("thema_id", themaId);
            fd.append("secretary_id", secretaryId);

            sendRequest("getAPForm.php", fd, (response) => {
                openModal(response);
            });
        }

        // ---------- Ακύρωση Ανάθεσης ----------
        if (target.classList.contains("cancel-btn")) {
            const themaId = target.dataset.id;
            const secretaryId = localStorage.getItem("userId");

            const fd = new FormData();
            fd.append("thema_id", themaId);
            fd.append("secretary_id", secretaryId);

            sendRequest("getCancelForm.php", fd, (response) => {
                openModal(response);
            });
        }

        // ---------- Μετάβαση σε περατωμένη ----------
        if (target.classList.contains("complete-btn")) {
            const themaId = target.dataset.id;
            const fd = new FormData();
            fd.append("thema_id", themaId);

            sendRequest("completeThema.php", fd, (response) => {
                alert(response.trim());
                if (response.includes("επιτυχώς")) {
                    window.location.href = "secretary.html";
                }
            });
        }
    });

    // =====================
    // Form Submit Handling
    // =====================
    document.body.addEventListener("submit", (e) => {
        if (e.target.id === "apForm") {
            e.preventDefault();
            const fd = new FormData(e.target);
            sendRequest("saveAP.php", fd, (response) => {
                alert(response.trim());
                closeModal();
            });
        }

        if (e.target.id === "cancelForm") {
            e.preventDefault();
            const fd = new FormData(e.target);
            sendRequest("cancelAssignment.php", fd, (response) => {
                alert(response.trim());
                closeModal();
                window.location.href = "secretary.html";
            });
        }
    });

    // =====================
    // Modal Utilities
    // =====================
    function openModal(htmlContent) {
        modalBody.innerHTML = htmlContent;
        modal.style.display = "block";

       
        modal.querySelectorAll(".close, .close-btn").forEach(btn => {
            btn.replaceWith(btn.cloneNode(true));
        });

       
        modal.querySelectorAll(".close, .close-btn").forEach(btn => {
            btn.addEventListener("click", closeModal);
        });

        
        window.onclick = e => {
            if (e.target === modal) closeModal();
        };
    }

    function closeModal() {
        modal.style.display = "none";
        modalBody.innerHTML = "";
    }
});

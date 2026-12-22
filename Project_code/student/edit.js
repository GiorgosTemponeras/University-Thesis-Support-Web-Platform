// Get logged-in student ID
const userId = localStorage.getItem("userId");

// Generic XHR helper that injects response HTML into a target element and optionally calls a callback
function sendRequest(url, formData, targetId, callback) {
    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            if (targetId) {
                const targetEl = document.getElementById(targetId);
                if(targetEl) targetEl.innerHTML = this.responseText;
            }
            if (callback) callback(this.responseText);
        }
    };
    xhttp.open("POST", url, true);
    xhttp.send(formData);
}

// -------------------- UTILITY: Get first thema --------------------
function getFirstThema(callback) {
    const firstRow = document.querySelector("#topic-data tr");
    if (!firstRow) {
        alert("Δεν υπάρχει θέμα για τον φοιτητή.");
        return;
    }
    const thema_id = firstRow.cells[0].textContent.trim();
    const status = firstRow.cells[2].textContent.trim();
    callback({thema_id, status});
}

// -------------------- SHOW SECTION --------------------
function showSection(section) {
    document.querySelectorAll(".section").forEach(sec => sec.style.display = "none");
    const secEl = document.getElementById("sec-" + section);
    if(secEl) secEl.style.display = "block";

    if (section === "topic") loadTopics();
    if (section === "profile") loadProfile();
    if (section === "manage") loadManage();
}

// -------------------- PROFILE --------------------
function loadProfile() {
    const fd = new FormData();
    fd.append("foititis_AM", userId);
    sendRequest("getProfile.php", fd, "profile-data");
}

function openProfileModal(id, email, mail_address, tel, phone) {
    document.getElementById("prof-id").value = id;
    document.getElementById("prof-email-input").value = email;
    document.getElementById("prof-mail-input").value = mail_address;
    document.getElementById("prof-tel-input").value = tel;
    document.getElementById("prof-phone-input").value = phone;
    document.getElementById("profileModal").style.display = "flex";
}

function closeProfileModal() {
    document.getElementById("profileModal").style.display = "none";
}

function saveProfile() {
    const fd = new FormData();
    fd.append("foititis_AM", document.getElementById("prof-id").value);
    fd.append("email", document.getElementById("prof-email-input").value);
    fd.append("mail_address", document.getElementById("prof-mail-input").value);
    fd.append("tel_number", document.getElementById("prof-tel-input").value);
    fd.append("phone_number", document.getElementById("prof-phone-input").value);

    sendRequest("updateProfile.php", fd, "profile-data");
    closeProfileModal();
}

// -------------------- TOPICS --------------------
function loadTopics() {
    const fd = new FormData();
    fd.append("foititis_AM", userId);
    sendRequest("getTopic.php", fd, "topic-data", () => {
        const firstRow = document.querySelector("#topic-data tr");
        if (!firstRow) return;
        const status = firstRow.cells[2].textContent.trim();
        const thema_id = firstRow.cells[0].textContent.trim();
        setupManageSidebar(status, thema_id);
    });
}

// -------------------- INVITE --------------------
function showInviteSection(thema_id) {
    document.querySelectorAll(".section").forEach(sec => sec.style.display = "none");
    document.getElementById("sec-invite").style.display = "block";
    document.getElementById("invite-thema-id").value = thema_id;

    const fd = new FormData();
    fd.append("thema_id", thema_id);
    fd.append("foititis_AM", userId);

    
    sendRequest("getProfessors.php", fd, "invite-data", () => {
        const inviteData = document.getElementById("invite-data");
        const buttons = inviteData.querySelectorAll("button[data-kath-id]");

        if (!buttons.length) {
            inviteData.innerHTML = "<p>Δεν βρεθηκαν καθηγητες</p>";
        } else {
            buttons.forEach(btn => {
                btn.addEventListener("click", () => sendInvitation(btn.dataset.kathId, thema_id));
            });
        }
    });
}


function sendInvitation(kath_id, thema_id) {
    const fd = new FormData();
    fd.append("action", "invite");
    fd.append("thema_id", thema_id);
    fd.append("foititis_AM", userId);
    fd.append("kathigitis_id", kath_id);

    sendRequest("updateManage.php", fd, null);
    alert("Πρόσκληση στάλθηκε με επιτυχία");
    showSection("home");
}

document.querySelectorAll('.nav-btn[data-section="invite"]').forEach(btn => {
    btn.addEventListener("click", e => {
        e.preventDefault();
        getFirstThema((thema) => showInviteSection(thema.thema_id));
    });
});

// -------------------- UPLOAD --------------------
let tempLinks = [];

document.getElementById("add-link-btn").addEventListener("click", () => {
    document.getElementById("linkModal").style.display = "flex";
});
document.getElementById("link-cancel").addEventListener("click", () => {
    document.getElementById("linkModal").style.display = "none";
});
document.getElementById("link-ok").addEventListener("click", () => {
    const name = document.getElementById("link-name").value.trim();
    const url = document.getElementById("link-url").value.trim();
    if (!name || !url) return alert("Συμπληρώστε όνομα και σύνδεσμο");

    tempLinks.push({ title: name, url: url });
    const li = document.createElement("li");
    li.textContent = `${name}: ${url}`;
    document.getElementById("temp-links-list").appendChild(li);
    document.getElementById("link-name").value = "";
    document.getElementById("link-url").value = "";
    document.getElementById("linkModal").style.display = "none";
});

document.getElementById("cancel-add-material").addEventListener("click", () => {
    tempLinks = [];
    document.getElementById("temp-links-list").innerHTML = "";
    showSection("home");
});

function saveUpload() {
    const title = document.getElementById("upload-title").value.trim();
    const pdfFile = document.getElementById("upload-pdf").files[0];
    if (!title) return alert("Συμπληρώστε τίτλο");

    getFirstThema((thema) => {
        const fd = new FormData();
        fd.append("action", "saveUpload");
        fd.append("foititis_AM", userId);
        fd.append("thema_id", thema.thema_id);
        fd.append("title", title);
        if (pdfFile) fd.append("pdf", pdfFile);
        tempLinks.forEach((l, idx) => {
            fd.append(`links[${idx}][title]`, l.title);
            fd.append(`links[${idx}][url]`, l.url);
        });
        sendRequest("updateManage.php", fd, null);
        alert("Πρόχειρο κείμενο αποθηκεύτηκε με επιτυχία");
        tempLinks = [];
        document.getElementById("temp-links-list").innerHTML = "";
        showSection("home");
    });
}

// -------------------- EXAM --------------------
document.querySelectorAll('input[name="exam-type"]').forEach(radio => {
    radio.addEventListener("change", () => {
        const diaField = document.getElementById("aithousa-field");
        const onlineField = document.getElementById("link-field");
        if (radio.value === "dia_zwshs") {
            diaField.style.display = "block";
            onlineField.style.display = "none";
        } else if (radio.value === "online") {
            diaField.style.display = "none";
            onlineField.style.display = "block";
        }
    });
});

document.getElementById("submit-exam-info").addEventListener("click", () => {
    const dateTime = document.getElementById("exam-datetime").value;
    const examType = document.querySelector('input[name="exam-type"]:checked')?.value;
    const aithousa = document.getElementById("aithousa").value.trim();
    const linkExam = document.getElementById("link-exam").value.trim();
    if (!dateTime || !examType) return alert("Συμπληρώστε ημερομηνία/ώρα και τύπο εξέτασης");

    getFirstThema((thema) => {
        const fd = new FormData();
        fd.append("action", "addExam");
        fd.append("thema_id", thema.thema_id);
        fd.append("foititis_AM", userId);
        fd.append("imerominia_ejetasis", dateTime);
        fd.append("tropos_ejetasis", examType);
        if (examType === "dia_zwshs") fd.append("aithousa", aithousa);
        if (examType === "online") fd.append("link_ejetasis", linkExam);
        sendRequest("updateManage.php", fd, null);
        alert("Η εξέταση καταχωρήθηκε επιτυχώς!");
        showSection("home");
    });
});

//------------------------praktiko------------------

function showPraktikoSection(thema_id) {
    document.querySelectorAll(".section").forEach(sec => sec.style.display = "none");
    document.getElementById("sec-praktiko").style.display = "block";

    const fd = new FormData();
fd.append("action", "getPraktiko");
fd.append("thema_id", thema_id);
fd.append("foititis_AM", userId);

sendRequest("updateManage.php", fd, null, (response) => {
    let praktikoBtn = document.getElementById("open-praktiko-btn");
    let msg = document.getElementById("praktiko-message");

    if (response && response.trim() !== "") {
        praktikoBtn.style.display = "inline-block";
        msg.style.display = "none";
        praktikoBtn.onclick = () => window.open(response.trim(), "_blank");
    } else {
        praktikoBtn.style.display = "none";
        msg.style.display = "block";
    }
});

}

function saveNimerthsLink() {
    const link = document.getElementById("nimerths-link").value.trim();
    if (!link) return alert("Συμπληρώστε το σύνδεσμο");

    getFirstThema((thema) => {
        const fd = new FormData();
        fd.append("action", "saveNimerthsLink");
        fd.append("thema_id", thema.thema_id);
        fd.append("foititis_AM", userId);
        fd.append("link", link);

        sendRequest("updateManage.php", fd, null, (resp) => {
            if (resp.trim() === "success") {
                alert("link ok");

                // Εμφάνιση link κάτω από τη φόρμα
                const display = document.getElementById("nimerths-display");
                const urlEl = document.getElementById("nimerths-url");
                urlEl.textContent = link;
                urlEl.href = link;
                display.style.display = "block";

            } else {
                alert("Μη έγκυρος σύνδεσμος");
            }
        });
    });
}



// -------------------- MANAGE --------------------
function loadManage() {}
function uploadDraft(thema_id, fileInputId) {
    const fileInput = document.getElementById(fileInputId);
    if (!fileInput || !fileInput.files[0]) return;
    const fd = new FormData();
    fd.append("action", "uploadDraft");
    fd.append("thema_id", thema_id);
    fd.append("foititis_AM", userId);
    fd.append("draft", fileInput.files[0]);
    sendRequest("updateManage.php", fd);
}
function addLink(thema_id, link) {
    const fd = new FormData();
    fd.append("action", "addLink");
    fd.append("thema_id", thema_id);
    fd.append("foititis_AM", userId);
    fd.append("link", link);
    sendRequest("updateManage.php", fd);
}
function addRepository(thema_id, repo) {
    const fd = new FormData();
    fd.append("action", "addRepository");
    fd.append("thema_id", thema_id);
    fd.append("foititis_AM", userId);
    fd.append("repo", repo);
    sendRequest("updateManage.php", fd);
}
function setExam(thema_id, date, mode, info) {
    const fd = new FormData();
    fd.append("action", "setExam");
    fd.append("thema_id", thema_id);
    fd.append("foititis_AM", userId);
    fd.append("date", date);
    fd.append("mode", mode);
    fd.append("info", info);
    sendRequest("updateManage.php", fd);
}

// -------------------- ADD MATERIAL --------------------
function showAddMaterialSection(thema_id) {
    document.querySelectorAll(".section").forEach(sec => sec.style.display = "none");
    document.getElementById("sec-add-material").style.display = "block";
    document.getElementById("add-thema-id").value = thema_id;
    tempLinks = [];
    document.getElementById("temp-links-list").innerHTML = "";
}

// -------------------- EXAM INFO --------------------
function showExamInfoSection(thema_id) {
    document.querySelectorAll(".section").forEach(sec => sec.style.display = "none");
    const sec = document.getElementById("sec-exam-info");
    if (sec) sec.style.display = "block";
    const themaInput = document.getElementById("exam-thema-id");
    if (themaInput) themaInput.value = thema_id;
    const form = document.getElementById("exam-info-form");
    if (form) form.reset();
    document.getElementById("aithousa-field").style.display = "none";
    document.getElementById("link-field").style.display = "none";
}

// -------------------- INITIAL LOAD --------------------
showSection("topic");

console.log("✅ UploadJS loaded");

const uploadForm = document.getElementById("UploadForm");
const filesTable = document.querySelector("#filesTable tbody");
const diplomasContainer = document.getElementById("diplomasContainer");
const editPopup = document.getElementById("editPopup");
const editForm = document.getElementById("editForm");

// ----------------- Generic XHR helper -----------------
function sendRequest(url, formData, callback) {
    const xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200) {
                try {
                    const res = JSON.parse(this.responseText);
                    callback(res);
                } catch (err) {
                    console.error("⚠ JSON parse error:", err, "\nResponse:", this.responseText);
                }
            } else {
                console.error("⚠ XHR connection error. Status:", this.status);
            }
        }
    };

    xhttp.onerror = function () {
        console.error("⚠ XHR network error");
    };

    xhttp.open("POST", url, true);
    xhttp.send(formData);
}

// ----------------- Load Diplomas -----------------
function loadDiplomas() {
    const fd = new FormData();
    const teacherId = localStorage.getItem("userId") || 0;
    fd.append("kathigitis_id", teacherId);

    sendRequest("getDiplomas.php", fd, (res) => {
        filesTable.innerHTML = res.table || "<tr><td colspan='6'>Δεν βρέθηκαν διπλωματικές.</td></tr>";
        diplomasContainer.style.display = "block";
    });
}

// ----------------- Toggle diplomas table -----------------
document.getElementById("loadBtn").addEventListener("click", () => {
    if (diplomasContainer.style.display === "none" || diplomasContainer.style.display === "") {
        loadDiplomas();
    } else {
        diplomasContainer.style.display = "none";
    }
});

// ----------------- Add Diploma -----------------
uploadForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const fd = new FormData(uploadForm);
    const teacherId = localStorage.getItem("userId") || 0;
    fd.append("kathigitis_id", teacherId);

    sendRequest("addDiploma.php", fd, (res) => {
        alert(res.message);
        if (res.status === "success") {
            
            window.location.reload();
        }
    });
});

// ----------------- Delete Diploma -----------------
function deleteDiploma(id) {
    if (!confirm("Are you sure you want to delete this diploma?")) return;

    const fd = new FormData();
    fd.append("id", id);
    fd.append("kathigitis_id", localStorage.getItem("userId") || 0);

    sendRequest("deleteDiploma.php", fd, (res) => {
        alert(res.message);
        if (res.status === "success") loadDiplomas();
    });
}

// ----------------- Edit Diploma -----------------
function openEditPopup(id) {
    const row = document.getElementById(`row-${id}`);
    if (!row) return;

    document.getElementById("editId").value = id;
    document.getElementById("editTitle").value = row.querySelector(".title").innerText;
    document.getElementById("editDescription").value = row.querySelector(".description").innerText;

    editPopup.style.display = "flex";
}

function closePopup() {
    editPopup.style.display = "none";
}

editForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const fd = new FormData(editForm);
    fd.append("kathigitis_id", localStorage.getItem("userId") || 0);

    sendRequest("updateDiploma.php", fd, (res) => {
        alert(res.message);
        if (res.status === "success") {
            closePopup();
            loadDiplomas();
        }
    });
});

// Sidebar 
document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn = document.getElementById("menu-toggle");
    const navbar = document.querySelector(".navbar");
    const profileMenu = document.getElementById("profile-menu");
    const dropdown = document.getElementById("dropdown-menu");

    
    profileMenu.addEventListener("click", (e) => {
        e.stopPropagation(); 
        dropdown.classList.toggle("show");
    });

    
    document.addEventListener("click", () => {
        dropdown.classList.remove("show");
    });

    toggleBtn.addEventListener("click", () => {
        navbar.classList.toggle("active");
    });
});


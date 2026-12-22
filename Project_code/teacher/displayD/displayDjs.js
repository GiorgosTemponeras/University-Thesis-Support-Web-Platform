import { generatePraktiko } from './Generate_practiko.js';


function sendRequest(url, formData, callback) {
    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            callback(this.responseText);
        }
    };
    xhttp.open("POST", url, true);
    xhttp.send(formData);
}


function loadThemata() {
    const teacherId = localStorage.getItem("userId");
    if (!teacherId) return;

    const fd = new FormData();
    fd.append("teacher_id", teacherId);
    fd.append("status", document.getElementById("statusFilter").value);
    fd.append("role", document.getElementById("roleFilter").value);

    sendRequest("getThemata.php", fd, (resp) => {
        document.getElementById("themataData").innerHTML = resp;
    });
}


function showInfo(themaId) {
    const fd = new FormData();
    fd.append("thema_id", themaId);

    sendRequest("getThemataInfo.php", fd, (resp) => {
        document.getElementById("infoContent").innerHTML = resp;
        document.getElementById("infoPopup").style.display = "block";
        document.getElementById("overlay").style.display = "block";
    });
}

function closeInfoPopup() {
    document.getElementById("infoPopup").style.display = "none";
    document.getElementById("overlay").style.display = "none";
}


function showLinks(themaId) {
    const fd = new FormData();
    fd.append("thema_id", themaId);

    sendRequest("getUploads.php", fd, (resp) => {
        document.getElementById("linksContent").innerHTML = resp;
        document.getElementById("linksPopup").style.display = "block";
        document.getElementById("overlay").style.display = "block";
    });
}

function closeLinksPopup() {
    document.getElementById("linksPopup").style.display = "none";
    document.getElementById("overlay").style.display = "none";
}


function setThemaIdAndGo(themaId) {
    localStorage.setItem("thema_id", themaId);
    window.location.href = "../diaxeirisi/diaxeirisi.html";
}


document.addEventListener("DOMContentLoaded", () => {
    
    loadThemata();

    
    const toggleBtn = document.getElementById("menu-toggle");
    const navbar = document.querySelector(".navbar");
    const profileMenu = document.getElementById("profile-menu");
    const dropdown = document.getElementById("dropdown-menu");

    toggleBtn.addEventListener("click", () => navbar.classList.toggle("active"));

    profileMenu.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdown.classList.toggle("show");
    });

    document.addEventListener("click", () => dropdown.classList.remove("show"));

    
    const exportCSVBtn = document.getElementById("exportCSV");
    const exportJSONBtn = document.getElementById("exportJSON");

    if (exportCSVBtn) {
        exportCSVBtn.addEventListener("click", () => {
            const teacherId = localStorage.getItem("userId");
            if (!teacherId) return alert("Σφάλμα: Δεν βρέθηκε ο καθηγητής.");
            window.open(`exportCSV.php?teacher_id=${teacherId}`, "_blank");
        });
    }

    if (exportJSONBtn) {
        exportJSONBtn.addEventListener("click", () => {
            const teacherId = localStorage.getItem("userId");
            if (!teacherId) return alert("Σφάλμα: Δεν βρέθηκε ο καθηγητής.");
            window.open(`exportJSON.php?teacher_id=${teacherId}`, "_blank");
        });
    }

    
    window.loadThemata = loadThemata;
    window.showInfo = showInfo;
    window.closeInfoPopup = closeInfoPopup;
    window.showLinks = showLinks;
    window.closeLinksPopup = closeLinksPopup;
    window.setThemaIdAndGo = setThemaIdAndGo;
    window.generatePraktiko = generatePraktiko;
});

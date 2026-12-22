

const jsonTableBody = document.getElementById("jsonFilesTableBody");
const secretaryId = document.getElementById("secretaryId").value;


function sendRequest(url, formData, callback) {
    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            callback(this.responseText);
        }
    };
    xhttp.open("POST", url, true);
    xhttp.send(formData);
}


function loadJsonFiles() {
    const fd = new FormData();
    fd.append("secretary_id", secretaryId);

    sendRequest("getUploadedJson.php", fd, (response) => {
        jsonTableBody.innerHTML = response;
    });
}

function showJson(id) {
    const fd = new FormData();
    fd.append("id", id);

    sendRequest("getJsonContent.php", fd, (response) => {
        const modal = document.getElementById("infoModal");
        modal.innerHTML = response;
        modal.style.display = "block";

        modal.querySelectorAll(".close, .close-btn").forEach(btn => {
            btn.addEventListener("click", () => modal.style.display = "none");
        });

        window.onclick = e => {
            if (e.target === modal) modal.style.display = "none";
        };
    });
}

function deleteJson(id) {
    if (!confirm("Are you sure you want to delete this file?")) return;

    const fd = new FormData();
    fd.append("id", id);

    sendRequest("deleteJson.php", fd, () => loadJsonFiles());
}

document.getElementById("toggleJsonForm").addEventListener("click", () => {
    const formContainer = document.getElementById("jsonUploadFormContainer");
    formContainer.style.display = formContainer.style.display === "none" ? "block" : "none";
});


document.getElementById("showJsonFiles").addEventListener("click", () => {
    const filesContainer = document.getElementById("jsonFilesContainer");
    filesContainer.style.display = filesContainer.style.display === "none" ? "block" : "none";

    
    if(filesContainer.style.display === "block") {
        loadJsonFiles();
    }
});


loadJsonFiles();

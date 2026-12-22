document.getElementById("jsonUploadForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData();
    const fileInput = document.getElementById("jsonFile");
    const secretaryId = document.getElementById("secretaryId").value;

    if (fileInput.files.length === 0) {
        alert("Please select a JSON file.");
        return;
    }

    const fileName = fileInput.files[0].name;

   
    const rows = document.querySelectorAll("#jsonFilesTableBody tr td:first-child");
    for (let td of rows) {
        if (td.textContent === fileName) {
            alert("This file has already been uploaded.");
            return;
        }
    }

    formData.append("jsonFile", fileInput.files[0]);
    formData.append("secretary_id", secretaryId);

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            document.getElementById("uploadResult").innerText = this.responseText;
            document.getElementById("jsonUploadForm").reset();
            loadJsonFiles();
        }
    };
    xhttp.open("POST", "uploadJson.php", true);
    xhttp.send(formData);
});


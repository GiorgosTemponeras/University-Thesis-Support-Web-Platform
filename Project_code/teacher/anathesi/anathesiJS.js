
function searchFoititis() {
    const query = document.getElementById("searchFoititis").value.trim();
    if (!query) return;

    const fd = new FormData();
    fd.append("query", query);

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            document.getElementById("foititisResults").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "searchFoititis.php", true);
    xhttp.send(fd);
}


function selectFoititis(am) {
    document.getElementById("selectedFoititisAM").value = am;
    loadDiplomasPopup(); 
}


function loadDiplomasPopup() {
    const kathigitisId = localStorage.getItem("userId");
    const fd = new FormData();
    fd.append("kathigitis_id", kathigitisId);

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
            const tbody = document.querySelector("#diplomasTable tbody");
            tbody.innerHTML = this.responseText;
            document.getElementById("overlay").style.display = "block";
            document.getElementById("diplomasPopup").style.display = "block";
        }
    };
    xhttp.open("POST", "getDiplomasForPopup.php", true);
    xhttp.send(fd);
}


function closeDiplomasPopup() {
    document.getElementById("overlay").style.display = "none";
    document.getElementById("diplomasPopup").style.display = "none";
}


function assignDiploma(diploma_id) {
    const foititisAM = document.getElementById("selectedFoititisAM").value;
    const kathigitisId = localStorage.getItem("userId");

    if (!foititisAM) {
        alert("Παρακαλώ επιλέξτε φοιτητή πρώτα!");
        return;
    }

    const fd = new FormData();
    fd.append("diploma_id", diploma_id);
    fd.append("foititis_AM", foititisAM);
    fd.append("kathigitis_id", kathigitisId);

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4) {
            if (this.status === 200) {
                try {
                    const resp = JSON.parse(this.responseText);
                    alert(resp.message); 

                    if (resp.success) {
                        closeDiplomasPopup(); 
                        searchFoititis(); 
                    }
                } catch (e) {
                    alert("❌ Σφάλμα: Μη έγκυρη απάντηση από τον server.");
                }
            } else {
                alert("❌ Σφάλμα κατά την επικοινωνία με τον server!");
            }
        }
    };
    xhttp.open("POST", "assignDiploma.php", true);
    xhttp.send(fd);
}


function cancelAssignment(am) {
    const kathigitisId = localStorage.getItem("userId");
    if (!confirm("Είστε σίγουροι ότι θέλετε να αναιρέσετε την ανάθεση;")) return;

    const fd = new FormData();
    fd.append("foititis_AM", am);
    fd.append("kathigitis_id", kathigitisId);

    const xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4) {
            if (this.status === 200) {
                alert(this.responseText);
                searchFoititis(); 
            } else {
                alert("Σφάλμα κατά την αναιρέση!");
            }
        }
    };
    xhttp.open("POST", "cancelAssignment.php", true);
    xhttp.send(fd);
}



document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("menu-toggle");
  const navbar = document.querySelector(".navbar");
  const profileMenu = document.getElementById("profile-menu");
  const dropdown = document.getElementById("dropdown-menu");

  
  toggleBtn.addEventListener("click", () => {
    navbar.classList.toggle("active");
  });


  profileMenu.addEventListener("click", (e) => {
    e.stopPropagation(); 
    dropdown.classList.toggle("show");
  });

  
  document.addEventListener("click", () => {
    dropdown.classList.remove("show");
  });
});





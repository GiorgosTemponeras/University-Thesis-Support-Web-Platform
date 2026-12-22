
function sendRequest(url, formData, callback) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            if (callback) callback(this.responseText);
        }
    };
    xhttp.open("POST", url, true);
    xhttp.send(formData);
}


function loadInvitations() {
    const userId = localStorage.getItem("userId"); 
    if (!userId) {
        alert("Δεν βρέθηκε συνδεδεμένος καθηγητής.");
        return;
    }

    var fd = new FormData();
    fd.append("kathigitis_id", userId);

    sendRequest("getInvitations.php", fd, function(response) {
        var table = document.getElementById("data");
        if (table) {
            table.innerHTML = response;
        } else {
            console.error("Λείπει το στοιχείο με id='data'");
        }
    });
}


function updateInvitation(id, action) {
    var fd = new FormData();
    fd.append("invitation_id", id);
    fd.append("action", action);

    sendRequest("updateInvitation.php", fd, function(response) {
        response = response.trim();
        if (response === "full" || response === "full_reject") {
            alert("Και τα δύο μέλη τριμελούς έχουν ήδη οριστεί! Η πρόσκληση απορρίφθηκε.");
        } else if (response !== "ok") {
            alert("Σφάλμα: " + response);
        }
        loadInvitations();
    });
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



window.addEventListener("DOMContentLoaded", loadInvitations);

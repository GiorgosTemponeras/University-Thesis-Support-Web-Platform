document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.getElementById("loginForm");

    loginForm.addEventListener("submit", function(e) {
        e.preventDefault();

        const type = document.getElementById("type").value.trim();
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value.trim();

        const fd = new FormData();
        fd.append("type", type);
        fd.append("username", username);
        fd.append("password", password);

        const xhttp = new XMLHttpRequest();
        xhttp.onload = function() {
            if (this.status === 200) {
                try {
                    const res = JSON.parse(this.responseText);
                    alert(res.message);

                    if (res.status === "success") {
                        
                        if (res.userId) localStorage.setItem("userId", res.userId);

                        switch(type) {
                            case "teacher":
                                window.location.href = "../teacher/teacher.html";
                                break;
                            case "student":
                                window.location.href = "../student/student.html";
                                break;
                            case "secretary":
                                window.location.href = "../secretary/secretary.html";
                                break;
                        }
                    }
                } catch (err) {
                    console.error("Invalid JSON:", this.responseText);
                    alert("Σφάλμα από τον server. Δες το console.");
                }
            } else {
                alert("Σφάλμα σύνδεσης με τον server: " + this.status);
            }
        };

        xhttp.open("POST", "login.php", true);
        xhttp.send(fd);
    });
});


document.addEventListener("DOMContentLoaded", () => {

  // Sidebar toggle
  document.getElementById("menu-toggle").addEventListener("click", () => {
    document.querySelector(".navbar").classList.toggle("active");
  });

  // Profile dropdown toggle
  const profileMenu = document.getElementById("profile-menu");
  const dropdown = document.getElementById("dropdown-menu");
  profileMenu.addEventListener("click", (e) => {
    e.stopPropagation();
    dropdown.classList.toggle("show");
  });
  document.addEventListener("click", () => dropdown.classList.remove("show"));

  // =========================
  // Welcome message via AJAX
  // =========================
  const userId = localStorage.getItem("userId");
  if (!userId) return;

  const fd = new FormData();
  fd.append("kathigitis_id", userId);

  const xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState === 4 && this.status === 200) {
      const welcomeMsg = document.getElementById("welcome-message");
      if (welcomeMsg) welcomeMsg.innerHTML = this.responseText;
    }
  };
  xhttp.open("POST", "getKathigitisName.php", true);
  xhttp.send(fd);

});

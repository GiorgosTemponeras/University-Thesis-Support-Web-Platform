document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("menu-toggle");
  const navbar = document.querySelector(".navbar");
  const content = document.getElementById("content");

  
  toggleBtn.addEventListener("click", () => {
    navbar.classList.toggle("active");
  });

  
  const profileMenu = document.getElementById("profile-menu");
  const dropdown = document.getElementById("dropdown-menu");

  profileMenu.addEventListener("click", (e) => {
    e.stopPropagation(); 
    dropdown.classList.toggle("show");
  });

  
  document.addEventListener("click", () => {
    dropdown.classList.remove("show");
  });

  
});

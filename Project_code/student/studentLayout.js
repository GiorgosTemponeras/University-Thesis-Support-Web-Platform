document.addEventListener("DOMContentLoaded", () => {
  const navBtns = document.querySelectorAll(".nav-btn");
  const navbar = document.querySelector(".navbar");
  const menuToggle = document.getElementById("menu-toggle");
  const profileMenu = document.getElementById("profile-menu");
  const dropdownMenu = document.getElementById("dropdown-menu");

  
  showSection("home");

  
  menuToggle.addEventListener("click", () => {
    navbar.classList.toggle("active");
  });

  
  navBtns.forEach(btn => {
    const section = btn.dataset.section;

    if (section === "manage") {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const li = btn.parentElement;
        li.classList.toggle("active"); 
      });
    } else {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        showSection(section);

        document.querySelectorAll(".navbar a").forEach(link => link.classList.remove("active"));
        btn.classList.add("active");

        navbar.classList.remove("active");
      });
    }
  });


  const homeBtn = document.querySelector('.navbar a[href="student.html"]');
  if (homeBtn) {
    homeBtn.addEventListener("click", (e) => {
      e.preventDefault();
      showSection("home");

      document.querySelectorAll(".navbar a").forEach(link => link.classList.remove("active"));
      homeBtn.classList.add("active");

      navbar.classList.remove("active");
    });
  }


  profileMenu.addEventListener("click", (e) => {
    e.stopPropagation();
    dropdownMenu.classList.toggle("show");
  });

  document.addEventListener("click", (e) => {
    if (!profileMenu.contains(e.target)) {
      dropdownMenu.classList.remove("show");
    }
  });

  const dropdownProfileBtn = document.getElementById("dropdown-profile");
  if (dropdownProfileBtn) {
    dropdownProfileBtn.addEventListener("click", (e) => {
      e.preventDefault();
      showSection("profile");
      document.querySelectorAll(".navbar a").forEach(link => link.classList.remove("active"));
      dropdownMenu.classList.remove("show");
      navbar.classList.remove("active");
    });
  }
});


function setupManageSidebar(status, thema_id) {
  const manageLi = document.querySelector('.nav-btn[data-section="manage"]').parentElement;

  
  const oldSubmenu = manageLi.querySelector(".submenu");
  if (oldSubmenu) oldSubmenu.remove();

  const submenu = document.createElement("ul");
  submenu.classList.add("submenu");

  const navbar = document.querySelector(".navbar");


  if (status === "ypo_anathesi") {
    const li = document.createElement("li");
    const a = document.createElement("a");
    a.href = "#";
    a.textContent = "Πρόσκληση καθηγητών";
    a.addEventListener("click", (e) => {
      e.preventDefault();
      showInviteSection(thema_id);
      navbar.classList.remove("active");
    });
    li.appendChild(a);
    submenu.appendChild(li);
  }

 
  if (status === "ypo_ejetash") {
    const buttons = [
      { text: "Πρόσθεσε υλικό", action: () => showAddMaterialSection(thema_id) },
      { text: "Πληροφορίες εξέτασης", action: () => showExamInfoSection(thema_id) },
      { text: "Προβολή πρακτικού", action: () => showPraktikoSection(thema_id) }

    ];

buttons.forEach(btn => {
  const li = document.createElement("li");
  const a = document.createElement("a");
  a.href = "#";
  a.textContent = btn.text;
  a.addEventListener("click", (e) => {
    e.preventDefault();
    e.stopPropagation(); 

    
    btn.action();

  
    navbar.classList.remove("active");

    
    manageLi.classList.remove("active");
  });
  li.appendChild(a);
  submenu.appendChild(li);
});



  }

  if (submenu.children.length > 0) {
    manageLi.appendChild(submenu);
  }
}

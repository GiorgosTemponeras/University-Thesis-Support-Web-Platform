
function sendRequest(url, formData, callback) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            callback(this.responseText);
        }
    };
    xhttp.open("POST", url, true);
    xhttp.send(formData);
}


const kathId = localStorage.getItem("userId");

(function loadAvgTime() {
    const fd = new FormData();
    fd.append("kathigitis_id", kathId);

    sendRequest("getAverageTimes.php", fd, (resp) => {
        const data = JSON.parse(resp);
        const ctx = document.getElementById("avgTimeChart").getContext("2d");
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Ως Επιβλέπων", "Ως Μέλος 2/3"],
                datasets: [{
                    label: 'Μέσος χρόνος (ημέρες)',
                    data: [data.epivlepwn, data.kath2_3],
                    backgroundColor: ['#4e79a7', '#f28e2b']
                }]
            },
            options: {
                responsive: true,
                plugins: { 
                    legend: { labels: { color: '#000' } }, // black legend text
                    tooltip: { bodyColor: '#000', titleColor: '#000' } // black tooltips
                },
                scales: { 
                    x: { ticks: { color: '#000' } }, // black x-axis text
                    y: { beginAtZero: true, ticks: { color: '#000' } } // black y-axis text
                }
            }
        });
    });
})();

// 2️⃣ Average Grade Graph
(function loadAvgGrade() {
    const fd = new FormData();
    fd.append("kathigitis_id", kathId);

    sendRequest("getAverageBathmos.php", fd, (resp) => {
        const data = JSON.parse(resp);
        const ctx = document.getElementById("avgGradeChart").getContext("2d");
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Ως Επιβλέπων", "Ως Μέλος 2/3"],
                datasets: [{
                    label: 'Μέσος βαθμός',
                    data: [data.epivlepwn, data.kath2_3],
                    backgroundColor: ['#59a14f', '#edc949']
                }]
            },
            options: {
                responsive: true,
                plugins: { 
                    legend: { labels: { color: '#000' } },
                    tooltip: { bodyColor: '#000', titleColor: '#000' }
                },
                scales: { 
                    x: { ticks: { color: '#000' } },
                    y: { beginAtZero: true, max: 10, ticks: { color: '#000' } }
                }
            }
        });
    });
})();

// 3️⃣ Count of Themata Graph
(function loadCountThemata() {
    const fd = new FormData();
    fd.append("kathigitis_id", kathId);

    sendRequest("getCountThemata.php", fd, (resp) => {
        const data = JSON.parse(resp);
        const ctx = document.getElementById("countThemataChart").getContext("2d");
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ["Ως Επιβλέπων", "Ως Μέλος 2/3"],
                datasets: [{
                    label: 'Αριθμός Θεμάτων',
                    data: [data.epivlepwn, data.kath2_3],
                    backgroundColor: ['#ff6361', '#bc5090']
                }]
            },
            options: {
                responsive: true,
                plugins: { 
                    legend: { labels: { color: '#000' } },
                    tooltip: { bodyColor: '#000', titleColor: '#000' }
                },
                scales: { 
                    x: { ticks: { color: '#000' } },
                    y: { beginAtZero: true, precision: 0, ticks: { color: '#000' } }
                }
            }
        });
    });
})();


document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("menu-toggle");
  const navbar = document.querySelector(".navbar");
  const profileMenu = document.getElementById("profile-menu");
  const dropdown = document.getElementById("dropdown-menu");

  // Sidebar 
  toggleBtn.addEventListener("click", () => {
    navbar.classList.toggle("active");
  });

  // Profile dropdown toggle
  profileMenu.addEventListener("click", (e) => {
    e.stopPropagation(); 
    dropdown.classList.toggle("show");
  });

 
  document.addEventListener("click", () => {
    dropdown.classList.remove("show");
  });
});


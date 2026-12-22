

document.addEventListener("DOMContentLoaded", () => {
    const themaId = localStorage.getItem("thema_id");
    const kathigitisId = localStorage.getItem("userId");

    if (!themaId) return alert("Δεν βρέθηκε διπλωματική.");
    if (!kathigitisId) return alert("Δεν βρέθηκε το ID του καθηγητή (userId).");

    const display = document.getElementById("themaDisplay");
    if (display) display.textContent = "Διπλωματική ID: " + themaId;

    loadButtons();

    // -------------------- Generic XHR helper --------------------
    function sendRequest(url, formData, callback) {
        const xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState === 4) {
                if (this.status === 200) callback(this.responseText);
                else console.error("XHR error:", this.status, this.responseText);
            }
        };
        xhttp.open("POST", url, true);
        xhttp.send(formData);
    }

    // -------------------- Load buttons --------------------
    function loadButtons() {
        const fd = new FormData();
        fd.append("thema_id", themaId);
        fd.append("kathigitisId", kathigitisId);

        sendRequest("getThemaButtons.php", fd, function (html) {
            const container = document.getElementById("buttonContainer");
            if (container) {
                container.innerHTML = html || "<p>Δεν υπάρχουν διαθέσιμες ενέργειες για αυτή τη διπλωματική.</p>";
                attachButtonHandlers(container);
            } else console.error("Container not found: buttonContainer");
        });
    }

    // -------------------- Attach button handlers --------------------
    function attachButtonHandlers(container) {
        if (!container) return;

        Array.from(container.querySelectorAll("button")).forEach(btn => {
            const text = btn.innerText.trim();

            
            if (text === "Μελη τριμελους και προσκλησεις") {
                btn.onclick = showMembersPopup;
            }
            
            else if (text === "Ακυρωση αναθεσης") {
                btn.onclick = cancelThema;
            }
            
            else if (text === "Καταχωρηση σημειωσης") {
                btn.onclick = showNotePopup;
            }
            
            else if (text === "Ακυρωση διπλωματικης") {
                btn.onclick = cancelDiploma;
            }
            
            else if (text === "Αλλαγη σε Υπο εξεταση") {
                btn.onclick = setUnderExam;
            }
            
            else if (text === "Προχειρο κειμενο φοιτητη") {
                btn.onclick = showDraftPopup;
            }
            
            else if (text === "Ανακοινωση παρουσιασης") {
                btn.onclick = showExamAnnouncement;
            }
            
            else if (text === "Ενεργοποιηση βαθμολογησης") {
                btn.onclick = activateGrading;
            }
            
            else if (text === "Προβολη βαθμων τριμελους") {
                btn.onclick = viewCommitteeGrades;
            }
            
            else if (text === "Καταχωρηση βαθμου") {
                btn.onclick = submitGrade;
            }
        });
    }

    // -------------------- Helper Functions --------------------

   function showGenericModal(title, contentHtml) {
    
    const existing = document.getElementById("genericModal");
    if (existing) existing.remove();

    const overlay = document.createElement("div");
    overlay.id = "genericModal";
    overlay.className = "modal-overlay";

    const box = document.createElement("div");
    box.className = "modal-box";
    box.innerHTML = `
        ${title ? `<h3 class="modal-title">${title}</h3>` : ''}
        <div class="modal-content">${contentHtml}</div>
    `;

    overlay.appendChild(box);
    document.body.appendChild(overlay);

    
    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) overlay.remove();
    });

    return overlay; 
}
    // -------------------- Button Handlers --------------------

    function showMembersPopup() {
        const fd = new FormData();
        fd.append("thema_id", themaId);
        fd.append("kathigitisId", kathigitisId);
        sendRequest("getInvitations.php", fd, html => showGenericModal("Μέλη Τριμελούς & Προσκλήσεις", html));
    }

    function cancelThema() {
        if (!confirm("Είστε σίγουρος ότι θέλετε να ακυρώσετε αυτή τη διπλωματική;")) return;
        const fd = new FormData();
        fd.append("thema_id", themaId);
        fd.append("kathigitisId", kathigitisId);
        sendRequest("cancelThema.php", fd, response => {
            alert(response);
            if (response.includes("ακυρώθηκε")) window.history.back();
            else loadButtons();
        });
    }

    function showNotePopup() {
        const fd = new FormData();
        fd.append("thema_id", themaId);
        fd.append("kathigitis_id", kathigitisId);
        sendRequest("notePopup.php", fd, html => {
            const popupContainer = document.createElement("div");
            popupContainer.innerHTML = html;
            document.body.appendChild(popupContainer);

            popupContainer.addEventListener("click", e => {
                if (e.target && e.target.id === "closePopup") popupContainer.remove();
            });

            const submitBtn = popupContainer.querySelector("#submitNote");
            if (submitBtn) submitBtn.onclick = () => {
                const title = popupContainer.querySelector("#noteTitle").value.trim();
                const text = popupContainer.querySelector("#noteText").value.trim();
                if (!title || !text) return console.log("Σφάλμα: Συμπληρώστε τίτλο και κείμενο!");

                const fd2 = new FormData();
                fd2.append("thema_id", themaId);
                fd2.append("kathigitis_id", kathigitisId);
                fd2.append("title", title);
                fd2.append("note_text", text);

                sendRequest("addNote.php", fd2, resp => {
                    if (resp.trim() === "OK") {
                        console.log("Η σημείωση αποθηκεύτηκε!");
                        sendRequest("notePopup.php", fd2, newHtml => {
                            popupContainer.innerHTML = newHtml;
                            attachNoteOptionHandlers(popupContainer);
                        });
                    } else console.log("Σφάλμα από τον server: " + resp);
                });
            };

            attachNoteOptionHandlers(popupContainer);
        });
    }

    function attachNoteOptionHandlers(container) {
        container.querySelectorAll(".noteOption").forEach(noteBtn => {
            noteBtn.onclick = () => {
                const noteId = noteBtn.dataset.id;
                const fd = new FormData();
                fd.append("note_id", noteId);
                fd.append("kathigitis_id", kathigitisId);

                sendRequest("getNoteText.php", fd, noteHtml => {
                    const noteViewContainer = document.createElement("div");
                    noteViewContainer.className = "noteViewPopup";
                    noteViewContainer.innerHTML = noteHtml;
                    const closeNoteBtn = noteViewContainer.querySelector("#closeNote");
                    if (closeNoteBtn) closeNoteBtn.onclick = () => noteViewContainer.remove();
                    document.body.appendChild(noteViewContainer);
                });
            };
        });
    }

    function cancelDiploma() {
    
    const formHtml = `
        <form id="cancelDiplomaForm" class="cancel-form">
            <label>Αριθμός ΓΕ:</label><br>
            <input type="text" name="GS_num" required><br><br>

            <label>Έτος ΓΕ:</label><br>
            <input type="number" name="GS_year" required><br><br>

            <button type="submit">Υποβολή</button>
            <button type="button" id="cancelPopupBtn">Ακύρωση</button>
        </form>
    `;

    showGenericModal("Ακύρωση Διπλωματικής", formHtml);

    const form = document.getElementById("cancelDiplomaForm");
    if (form) {
        form.onsubmit = e => {
            e.preventDefault();

            const fd = new FormData(form);
            fd.append("thema_id", themaId);
            fd.append("kathigitis_id", kathigitisId); 

            sendRequest("submitCancelDiploma.php", fd, resp => {
                alert(resp);
                if (resp.includes("επιτυχώς")) {
                    document.getElementById("genericModal").remove();
                    window.history.back();
                }
            });
        };
    }

    
    const cancelBtn = document.getElementById("cancelPopupBtn");
    if (cancelBtn) {
        cancelBtn.onclick = () => {
            const modal = document.getElementById("genericModal");
            if (modal) modal.remove();
        };
    }
}


    


    function setUnderExam() {
        if (!confirm("Είστε σίγουρος ότι θέλετε να αλλάξετε την κατάσταση σε Υπο εξέταση;")) return;
        const fd = new FormData();
        fd.append("thema_id", themaId);
        sendRequest("setUnderExam.php", fd, response => {
            alert(response);
            window.history.back();
        });
    }

    function showDraftPopup() {
        const fd = new FormData();
        fd.append("thema_id", themaId);
        sendRequest("draftPopup.php", fd, html => {
            const popupContainer = document.createElement("div");
            popupContainer.innerHTML = html;
            document.body.appendChild(popupContainer);

            const closeBtn = popupContainer.querySelector("#closePopup");
            if (closeBtn) closeBtn.onclick = () => popupContainer.remove();

            const linksBtn = popupContainer.querySelector("#viewLinks");
            if (linksBtn) linksBtn.onclick = () => {
                const fd2 = new FormData();
                fd2.append("upload_id", linksBtn.dataset.uploadId);
                sendRequest("uploadLinksPopup.php", fd2, linksHtml => {
                    const linksPopup = document.createElement("div");
                    linksPopup.innerHTML = linksHtml;
                    document.body.appendChild(linksPopup);
                    const closeLinksBtn = linksPopup.querySelector("#closeLinksPopup");
                    if (closeLinksBtn) closeLinksBtn.onclick = () => linksPopup.remove();
                });
            };
        });
    }

function showExamAnnouncement() {
    const fd = new FormData();
    fd.append("thema_id", themaId);
    fd.append("kathigitis_id", kathigitisId);

    sendRequest("examAnnouncement.php", fd, response => {
        if (response.startsWith("ERROR:")) {
            return alert(response.replace("ERROR:", "").trim());
        }

        
        const existingOverlay = document.getElementById("genericModal");
        if (existingOverlay) existingOverlay.remove();
        const existingPopup = document.querySelector(".popupContent");
        if (existingPopup) existingPopup.remove();

       
        const overlay = document.createElement("div");
        overlay.className = "modal-overlay";
        overlay.style.zIndex = "1000";  
        document.body.appendChild(overlay);

        
        const popupContainer = document.createElement("div");
        popupContainer.className = "popupContent";
        popupContainer.innerHTML = response;
        overlay.appendChild(popupContainer);

        
        const closeBtn = popupContainer.querySelector("#closeExamPopup");
        if (closeBtn) closeBtn.onclick = () => overlay.remove();

        
        const composeBtn = popupContainer.querySelector("#composeAnnouncementBtn");
        if (composeBtn) {
            composeBtn.onclick = () => {
                
                overlay.remove();

                const ejetasiId = composeBtn.dataset.examId;

                
                const popupHtml = `
                    <textarea id="anakoinwshText" rows="8" style="width:100%;" placeholder="Γράψτε εδώ την ανακοίνωση..."></textarea>
                    <br><br>
                    <button id="submitAnakoinwsh">Αποθήκευση</button>
                    <button id="closeAnakoinwshPopup" class="close-btn">Κλείσιμο</button>
                `;

               
                const composeOverlay = showGenericModal("Σύνθεση Ανακοίνωσης", popupHtml);

                
                document.getElementById("submitAnakoinwsh").onclick = () => {
                    const txt = document.getElementById("anakoinwshText").value.trim();
                    if (!txt) return alert("Συμπληρώστε το κείμενο ανακοίνωσης.");

                    const fd2 = new FormData();
                    fd2.append("ejetasi_id", ejetasiId);
                    fd2.append("anakoinwsh", txt);

                    sendRequest("saveAnakoinwsh.php", fd2, resp => {
                        if (resp.trim() === "OK") {
                            alert("Η ανακοίνωση αποθηκεύτηκε!");
                            composeOverlay.remove();
                        } else alert("Σφάλμα: " + resp);
                    });
                };

                
                document.getElementById("closeAnakoinwshPopup").onclick = () => composeOverlay.remove();
            };
        }
    });
}




    function activateGrading() {
        const fd = new FormData();
        fd.append("thema_id", themaId);
        sendRequest("activateGrading.php", fd, resp => {
            if (resp.trim() === "OK") {
                alert("Η βαθμολόγηση ενεργοποιήθηκε!");
                loadButtons();
            } else if (resp.trim() === "ALREADY") alert("Η βαθμολόγηση έχει ήδη ενεργοποιηθεί.");
            else console.error("Σφάλμα από τον server: " + resp);
        });
    }

    function viewCommitteeGrades() {
        const fd = new FormData();
        fd.append("thema_id", themaId);
        fd.append("kathigitis_id", kathigitisId);
        sendRequest("getCommitteeGrades.php", fd, resp => {
            if (resp.trim() === "NO_GRADES") return alert("Δεν υπάρχουν διαθέσιμοι βαθμοί για προβολή.");
            const popup = document.getElementById("viewGradesPopup");
            popup.style.display = "flex";
            document.getElementById("gradesContainer").innerHTML = resp;
            document.getElementById("closeViewGradesPopup").onclick = () => popup.style.display = "none";
        });
    }

    function submitGrade() {
        const gradePopup = document.getElementById("gradePopup");
        gradePopup.style.display = "flex";

        document.getElementById("closeGradePopup").onclick = () => gradePopup.style.display = "none";

        document.getElementById("submitGrade").onclick = () => {
            const goal = parseFloat(document.getElementById("gradeGoal").value);
            const time = parseFloat(document.getElementById("gradeTime").value);
            const quality = parseFloat(document.getElementById("gradeQuality").value);
            const overall = parseFloat(document.getElementById("gradeOverall").value);

            if ([goal, time, quality, overall].some(v => isNaN(v))) return alert("Συμπληρώστε όλους τους βαθμούς.");
            if ([goal, time, quality, overall].some(v => v < 0 || v > 10)) return alert("Όλοι οι βαθμοί πρέπει να είναι μεταξύ 0 και 10.");

            const fd = new FormData();
            fd.append("thema_id", themaId);
            fd.append("kathigitis_id", kathigitisId);
            fd.append("bathmos_goal", goal);
            fd.append("bathmos_time", time);
            fd.append("bathmos_quality", quality);
            fd.append("bathmos_overall", overall);

            sendRequest("saveGrade.php", fd, resp => {
                if (resp.trim() === "OK") {
                    alert("Η καταχώρηση ολοκληρώθηκε!");
                    gradePopup.style.display = "none";
                } else alert("Σφάλμα: " + resp);
            });
        };
    }
});

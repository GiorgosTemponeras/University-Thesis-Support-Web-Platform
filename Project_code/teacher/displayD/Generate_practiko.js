
import { PDFDocument, rgb } from 'https://cdn.jsdelivr.net/npm/pdf-lib@1.17.1/dist/pdf-lib.esm.min.js';

export async function generatePraktiko(themaId) {
  try {
    
    const resp = await fetch(`getPraktikoData.php?thema_id=${themaId}`);
    const json = await resp.json();
    if (!json.success) { 
      alert("Σφάλμα φόρτωσης δεδομένων"); 
      return; 
    }
    const d = json.data;

    
    const templateBytes = await fetch("./praktiko_ejetasis.pdf").then(r => r.arrayBuffer());

    
    const fontBytes = await fetch("./fonts/NotoSans-Regular.ttf").then(r => r.arrayBuffer());

    
    const pdfDoc = await PDFDocument.load(templateBytes);
    pdfDoc.registerFontkit(window.fontkit); 
    const notoFont = await pdfDoc.embedFont(fontBytes);

    const page = pdfDoc.getPages()[0];
    const { height } = page.getSize();

    
    let dateOnly = "", monthOnly = "", timeOnly = "";
    if (d.imarominia_ejetasis) {
      const exd = new Date(d.imarominia_ejetasis);
      dateOnly = exd.getDate().toString(); 
      monthOnly = exd.toLocaleString("el-GR", { month: "long" });
      timeOnly = exd.getHours().toString().padStart(2, "0") + ":" + exd.getMinutes().toString().padStart(2, "0");
    }

    
    const committee = [
      `${d.epivlepwn_fname} ${d.epivlepwn_lname}`,
      `${d.kathigitis2_fname} ${d.kathigitis2_lname}`,
      `${d.kathigitis3_fname} ${d.kathigitis3_lname}`
    ].sort((a,b) => a.localeCompare(b,'el'));

    
    const fields = [
      `${d.foititis_fname} ${d.foititis_lname}`,
      d.aithousa || d.link_ejetasis || "",
      String(dateOnly),
      String(monthOnly),
      String(timeOnly),
      `${d.epivlepwn_fname} ${d.epivlepwn_lname}`,
      `${d.kathigitis2_fname} ${d.kathigitis2_lname}`,
      `${d.kathigitis3_fname} ${d.kathigitis3_lname}`,
      "αριθμος",
      `${d.foititis_fname} ${d.foititis_lname}`,
      String(d.titlos || ""),
      `${d.epivlepwn_fname} ${d.epivlepwn_lname}`,
      `${d.foititis_fname} ${d.foititis_lname}`,
      String(committee[0] || ""),
      String(committee[1] || ""),
      String(committee[2] || ""),
      `${d.foititis_fname} ${d.foititis_lname}`,
      `${d.epivlepwn_fname} ${d.epivlepwn_lname}`,
      `${d.foititis_fname} ${d.foititis_lname}`,
      String(d.bathmos ?? ""), 
      `${d.epivlepwn_fname} ${d.epivlepwn_lname}`,
      "επιβλέπων",
      `${d.kathigitis2_fname} ${d.kathigitis2_lname}`,
      "Μέλος",
      `${d.kathigitis3_fname} ${d.kathigitis3_lname}`,
      "Μέλος",
      String(d.bathmos ?? ""),
      `${d.foititis_fname} ${d.foititis_lname}`
    ];

    
    const positions = [
      {x:160,y:height-160},{x:330,y:height-181},{x:90,y:height-192},{x:110,y:height-192},{x:390,y:height-192},
      {x:100,y:height-235},{x:100,y:height-248},{x:100,y:height-260},{x:400,y:height-280},{x:100,y:height-312},
      {x:200,y:height-333},{x:200,y:height-430},{x:160,y:height-453},{x:100,y:height-497},{x:100,y:height-508},{x:100,y:height-520},
      {x:100,y:height-550},{x:230,y:height-582},{x:100,y:height-604},{x:130,y:height-615},{x:100,y:height-673},
      {x:380,y:height-673},{x:100,y:height-684},{x:380,y:height-684},{x:100,y:height-696},{x:380,y:height-696},
      {x:320,y:height-706},{x:350,y:height-716},{x:100,y:height-760}
    ];

    fields.forEach((txt,i) => {
      page.drawText(txt, {
        x: positions[i].x,
        y: positions[i].y,
        size: 12,
        font: notoFont,
        color: rgb(0,0,0)
      });
    });

   
    const pdfBytes = await pdfDoc.save();
    const blob = new Blob([pdfBytes], { type: "application/pdf" });
    const url = URL.createObjectURL(blob);
    window.open(url,"_blank");

   
    const formData = new FormData();
    formData.append("thema_id", themaId);
    formData.append("praktiko_pdf", new File([blob], `praktiko_${themaId}.pdf`, { type: "application/pdf" }));

    await fetch("savePraktikoPdf.php", { method: "POST", body: formData });

  } catch (err) {
    console.error(err);
    alert("Σφάλμα κατά τη δημιουργία του PDF: " + err.message);
  }
}

document.getElementById("regForm").addEventListener("submit", function(e) {
  const form = e.target;

  const fname = form.fname.value;
  const mname = form.mname.value;
  const lname = form.lname.value;
  const suffix = form.suffix.value;
  const mobile = form.mobile.value;
  const section = form.section.value;
  const technology = form.technology.value;
  const batch = form.batch.value;
  const schoolid = form.schoolid.value;

  let confirmation = `Please confirm your details:\n\n` +
    `First Name: ${fname}\n` +
    `Middle Name: ${mname || "N/A"}\n` +
    `Family Name: ${lname}\n` +
    `Suffix: ${suffix || "N/A"}\n` +
    `Mobile: ${mobile}\n` +
    `Section: ${section}\n` +
    `Technology: ${technology}\n` +
    `Batch: ${batch}\n` +
    `School ID: ${schoolid}`;

  if (!confirm(confirmation)) {
    e.preventDefault();
  }
});

       
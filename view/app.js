document.querySelectorAll("form[action='#']").forEach(form => {
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    alert("Maquette statique (pas de backend).");
  });
});
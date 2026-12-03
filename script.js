const form = document.getElementById("formLocation");
const message = document.getElementById("message");

form.addEventListener("submit", function (e) {
  e.preventDefault();

  const donnees = new FormData(form);

  fetch("reservation.php", {
    method: "POST",
    body: donnees
  })
    .then(reponse => reponse.text())
    .then(texte => {
      message.textContent = texte;
      form.reset();
    })
    .catch(() => {
      message.textContent = "Une erreur est survenue, veuillez reessayer";
    });
});

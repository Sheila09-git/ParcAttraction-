const inputRecherche = document.getElementById("recherche");
const listeAttractions = document.getElementById("liste-attractions");
const filtreType = document.getElementById("type");
const filtreAge = document.getElementById("age");
const filtreStatut = document.getElementById("statut");
const filtreTri = document.getElementById("tri");

function chargerAttractions() {
  let mot = inputRecherche.value;

  let type = filtreType.value;

  let age = filtreAge.value;

  let statut = filtreStatut.value;

  let tri = filtreTri.value;

  fetch(
    `recherche.php?recherche=${mot}&type=${type}&age=${age}&statut=${statut}&tri=${tri}`,
  )
    .then((response) => response.json())

    .then((attractions) => {
      listeAttractions.innerHTML = "";

      attractions.forEach((attraction) => {
        listeAttractions.innerHTML += `
            <div class="col-md-4">

                <div class="card h-100 shadow">

                    <img src="${attraction.image}"
                        class="card-img-top"
                        alt="${attraction.nom}">

                    <div class="card-body">

                        <h5 class="card-title">
                            ${attraction.nom}
                        </h5>

                        <p class="card-text">
                            ${attraction.description.substring(0, 50)}...
                        </p>

                        <p>
                            Type : ${attraction.type}
                        </p>

                        <p>
                            Âge minimum : ${attraction.age_min} ans
                        </p>

                        <p>
                            Places disponibles : ${attraction.places_dispo}
                        </p>

                        <p>
                            ${
                              attraction.statut.toLowerCase() === "actif"
                                ? `<span class="badge bg-success">Actif</span>`
                                : `<span class="badge bg-danger">Fermé</span>`
                            }
                        </p>

                        <a href="reservation.php?id=${attraction.id}"
                            class="btn btn-primary w-100">

                            Réserver 

                        </a>

                    </div>

                </div>

            </div>
        `;
      });
    });
}
inputRecherche.addEventListener("input", chargerAttractions);
filtreType.addEventListener("change", chargerAttractions);

filtreAge.addEventListener("change", chargerAttractions);

filtreStatut.addEventListener("change", chargerAttractions);

filtreTri.addEventListener("change", chargerAttractions);

// Variable générale nécessaire pour la récupération de certaines données et l'initialisation des compteurs
const limitChamp = 4;
let nbChampAdress = {
    completeAddress: 2,
    citySearch: 2
};
let nbChampAdressReal = 1;
let nbChampCitySearch = 2;
const divAdressForm = document.querySelector(".adressForm");
const divCityForm = document.querySelector(".cityForm");

// Fonction qui ajoute un champ en fonction de plusieurs paramètres
function addField(container, type, name, placeholder, className) {
    if (container) {
        const newField = document.createElement("input");
        newField.type = type;
        newField.placeholder = placeholder;
        newField.name = name;
        newField.className = className;
        newField.required = true;
        container.appendChild(newField);
        return newField;
    }
    throw new DOMException("Container doesn't exist");
}

// Ajout une adresse complète dans la div adressForm
function addCompleteAddress() {
    if (nbChampAdress.completeAddress < limitChamp) {
        try {
            const newDiv = document.createElement("div");
            newDiv.className = "adressForm";

            const title = document.createElement("p");
            title.textContent = `Adresse ${nbChampAdressReal + 1}`;
            nbChampAdressReal++;
            newDiv.appendChild(title);

            const innerDiv = document.createElement("div");
            innerDiv.className = "adressFormTemplate";

            innerDiv.innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <input class="form-control" type="text" name="cp[]" id="cp" placeholder="Code Postal" required>
                        <div class="invalid-feedback">Veuillez saisir un code postal valide avec chiffres, <br> lettres et trait d'union.</div>
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="text" name="address[]" id="address" placeholder="Adresse d'habitation" required>
                        <div class="invalid-feedback">Veuillez saisir une adresse valide.</div>
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="text" name="cityCandidate[]" id="city" placeholder="Ville" required>
                        <div class="invalid-feedback">Veuillez saisir une ville valide.</div>
                    </div>
                </div>
            `;

            newDiv.appendChild(innerDiv);

            // Ajoutez la nouvelle adresse complète à la div adressForm
            divAdressForm.appendChild(newDiv);

            nbChampAdress.completeAddress++;
        } catch (error) {
            console.error(error.message);
        }
    }
}


// Ajoute une div citySearch
function addResearchZone() {
    const formGroup = document.querySelector('.form-group.cityForm');

    const newDiv = document.createElement("div");
    newDiv.id = `citySearch${nbChampCitySearch}`;
    newDiv.name = `citySearch${nbChampCitySearch}`;
    newDiv.innerHTML = `
        <label for="citySearch" class="form-label">Zone ${nbChampCitySearch}</label>
        <input type="text" class="form-control" id="citySearch" name="citySearch[]" placeholder="Zone ${nbChampCitySearch}" required>
        <!-- Message d'erreur pour la zone de recherche -->
        <div class="invalid-feedback">Veuillez saisir une zone de recherche.</div>

        <div class="input-group">
            <input type="number" id="rayon" name="rayon[]" class="form-control" min="0" step="1" placeholder="Rayon en Km" required>
            <!-- Message d'erreur pour le rayon -->
            <div class="input-group-append">
                <span class="input-group-text">Km</span>
            </div>
            <div class="invalid-feedback">Veuillez saisir un rayon valide.</div>
        </div>
    `;

    formGroup.appendChild(newDiv);

    nbChampCitySearch++;
    nbChampAdress.citySearch++;
}



function delAdressInput() {
    if (delLastChild(divAdressForm)) {
        nbChampAdress.completeAddress--; // Decrement completeAddress count
        nbChampAdressReal--; // Decrement the real address count
    }
}

// Supprime le dernier enfant de la div cityForm
function delReserchZone() {
    if (delLastChild(divCityForm)) {
        nbChampCitySearch--; // Decrement citySearch count
    }
}

// Fonction générique qui supprime le dernier enfant d'un élément
function delLastChild(element) {
    let firstChild = element.firstElementChild;
    let lastChild = element.lastElementChild;
    if (firstChild !== lastChild) {
        element.removeChild(lastChild);
        return true;
    }
    return false;
}

// Fonction pour retirer un fichier déposé avant de l'envoyer
function resetFile() {
    const xml = new XMLHttpRequest();
    xml.onreadystatechange = function () {
        if(this.readyState === 4 && this.status === 200) {
            const file = document.getElementById('inputGroupFile02')
            file.value = '';
        }
    }
    xml.open('GET', 'PageCommunicationPrecise.php')
    xml.send();
}

const buttonRemoveFile = document.getElementById('removeFile');
buttonRemoveFile.addEventListener('click', () => {
    resetFile();
});
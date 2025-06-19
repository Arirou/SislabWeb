/*******************************************
 *******************************************
 ***** Commented by Pierre-Yves Syska ******
 *******************************************
 *******************************************/

// Fonction ajax qui va renvoyer la valeur de l'id de la notification qui doit être supprimée
function deleteNotif() {
    let idNotification = document.getElementById('idNotification').value;
    $.ajax({
        url: '../controller/notifications.php',
        type: 'POST',
        data: {
            action: 'deleteNotif',
            idNotification: idNotification
        },
        success: function (response) {
            console.log(response);
            location.reload();
            alert("La notification a bien été supprimée.")
        },
        error: function (error) {
            console.error('Erreur', error);
        }
    });
}

// Fonction ajax qui va renvoyer la valeur de l'id de la notification qui doit être supprimée dans le controller
function deleteAll() {
    $.ajax({
        url: '../controller/notifications.php',
        type: 'POST',
        data: {
            action: 'deleteAll'
        },
        success: function (response) {
            console.log(response);
            location.reload();
            alert("Toutes les notifications ont bien été supprimées.")
        },
        error: function (error) {
            console.error('Erreur', error);
        }
    });
}

// Fonction ajax qui va renvoyer la valeur de l'id de la notification et de l'expéditeur qui doit être répondue dans le controller
function answer() {
    let idNotification = document.getElementById('idNotification').value;
    let idExpediteur = document.getElementById('idExpediteur').value;
    $.ajax({
            url: '../controller/notifications.php',
            type: 'POST',
            data: {
                action: 'answer',
                idNotification: idNotification,
                idExpediteur: idExpediteur
            },
            success: function (response) {
                console.log(response)
                location.reload();

            }
        }
    )
}

// Fonction ajax qui va renvoyer la valeur de l'id de la secrétaire et de la personne à qui envoyer un rappel pour déposer son CV dans le controller
function rappel() {
    let idSecretaire = document.getElementById('idSecretaire').value;
    let idEnvoi = document.getElementById('idEnvoi').value;
    $.ajax({
            url: '../controller/notifications.php',
            type: 'POST',
            data: {
                action: 'cv',
                idSecretaire: idSecretaire,
                idEnvoi: idEnvoi
            },
            success: function (response) {
                console.log(idSecretaire)
                console.log(idEnvoi)
                console.log(response)

            }
        }
    )
}
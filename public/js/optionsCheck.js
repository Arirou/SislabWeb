/*******************************************
 *******************************************
 ***** Commented by Pierre-Yves Syska ******
 *******************************************
 *******************************************/


// Fonction qui va afficher les checkbox des différents parcours selon la formation cochée
// Lorsque l'une des checkbox va apparaître, le texte indicatif va disparaître
function showHideCheckbox(triggerId, targetId) {
    var triggerCheckbox = document.getElementById(triggerId);
    var targetDiv = document.getElementById(targetId);
    var noFormationText = document.getElementById('noformation');

    if (triggerCheckbox.checked) {
        targetDiv.style.display = 'block';
        noFormationText.style.display = 'none';
    } else {
        targetDiv.style.display = 'none';

        var allTriggerCheckboxes = document.querySelectorAll('input[name="informatique"], input[name="commerce"], input[name="mathematiques"]');
        var allUnchecked = Array.from(allTriggerCheckboxes).every(function (checkbox) {
            return !checkbox.checked;
        });

        if (allUnchecked) {
            noFormationText.style.display = 'block';
        }
    }
}

// Fonction qui va décocher toutes les checkbox
function uncheckAllCheckboxes() {
    var checkboxes = document.querySelectorAll('input[type="checkbox"]');

    checkboxes.forEach(function (checkbox) {
        checkbox.checked = false;
    });
}

/*
function checkAll(idCheckAll, check){
    const checkAll = document.querySelector("#"+id)
    const divCheck = document.querySelector("#"+check)
    checkAll.addEventListener("change", function (){
        divCheck.forEach(function (checkbox){
            if (checkAll.checked){
                checkbox.checked = true;
            }
            checkbox.checked = false;
        })
    })


}
*/

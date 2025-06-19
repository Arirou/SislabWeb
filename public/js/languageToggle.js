/*******************************************
 *******************************************
 ** Commented by THéo Duterte RIChardot ****
 *******************************************
 *******************************************/

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('frenchOption').addEventListener('change', function () {
        console.log('French selected');
    });

    document.getElementById('englishOption').addEventListener('change', function () {
        console.log('English selected');
    });
});

document.addEventListener('click', function () {
    function toggleLanguage(isFrench) {
        const displayFrench = isFrench ? 'block' : 'none';
        const displayEnglish = isFrench ? 'none' : 'block';

        document.querySelectorAll('.viet-text').forEach(element => {
            element.style.display = displayFrench;
        });

        document.querySelectorAll('.english-text').forEach(element => {
            element.style.display = displayEnglish;
        });
    }

    document.getElementById('frenchOption').addEventListener('change', function () {
        if (this.checked) toggleLanguage(true);
    });

    document.getElementById('englishOption').addEventListener('change', function () {
        if (this.checked) toggleLanguage(false);
    });

    // Initialiser avec la langue par défaut
    toggleLanguage(document.getElementById('frenchOption').checked);
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.lang-option').forEach(el => {
        el.addEventListener('click', e => {
            e.preventDefault();
            const lang = el.dataset.lang;
            fetch('../Controller/lang_switch.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'lang=' + lang
            }).then(() => {
                location.reload();
            });
        });
    });
});

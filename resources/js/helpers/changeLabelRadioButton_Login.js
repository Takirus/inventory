document.addEventListener('DOMContentLoaded', function() {
    let localRadio = document.getElementById('type_local');
    let adRadio = document.getElementById('type_ad');
    let label = document.getElementById('login_label');


    console.log('Label element:', label);        // ← для отладки
    console.log('Local radio:', localRadio);
    console.log('AD radio:', adRadio);

    function updateLoginLabel() {
        if (adRadio.checked) {
            label.textContent = 'Логин пользователя AD';
        } else {
            label.textContent = 'Email';
        }
    }

    localRadio.addEventListener('change', updateLoginLabel);
    adRadio.addEventListener('change', updateLoginLabel);

    updateLoginLabel();
});

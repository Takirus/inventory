document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('changeGuard');
    const inputs = form.querySelectorAll('input[name="guard"]');

    async function updateTable() {
        const selectedGuards = [];

        inputs.forEach(input => {
            if (input.checked) selectedGuards.push(input.id === 'checkAD' ? 'ad' : 'web');
        });

        if (selectedGuards.length === 0) selectedGuards.push('web');

        try {
            const response = await fetch(window.location.pathname, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ guard: selectedGuards })
            });

            const data = await response.json();

            if (data.success) {
                // Обновляем ТОЛЬКО таблицу
                const tbody = document.querySelector('table tbody');
                tbody.innerHTML = data.html;

                // Обновляем заголовок
                const pageTitle = document.querySelector('h1');
                if (pageTitle) pageTitle.textContent = data.pageTitle;

                // Сохраняем галочки
                inputs.forEach(input => {
                    input.checked = selectedGuards.includes(input.id === 'checkAD' ? 'ad' : 'web');
                });
            }
        } catch (err) {
            console.error(err);
            alert('Ошибка обновления таблицы');
        }
    }

    inputs.forEach(input => input.addEventListener('change', updateTable));

    // Инициализация
    if (form) updateTable();
});

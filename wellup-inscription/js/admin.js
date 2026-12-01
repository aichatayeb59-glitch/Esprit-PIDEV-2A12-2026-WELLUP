// WELLUP BackOffice : recherche et tri de la liste des utilisateurs
(function () {
    const table = document.getElementById('usersTable');
    const search = document.getElementById('searchUsers');
    if (!table) return;
    const tbody = table.tBodies[0];

    if (search) search.addEventListener('input', () => {
        const q = search.value.toLowerCase().trim();
        Array.from(tbody.rows).forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    table.tHead.querySelectorAll('th').forEach((th, i) => {
        let asc = true;
        th.addEventListener('click', () => {
            const rows = Array.from(tbody.rows).filter(r => r.cells.length > 1);
            rows.sort((a, b) => {
                const x = a.cells[i].textContent.trim();
                const y = b.cells[i].textContent.trim();
                const nx = parseFloat(x), ny = parseFloat(y);
                const cmp = (!isNaN(nx) && !isNaN(ny)) ? nx - ny : x.localeCompare(y, 'fr');
                return asc ? cmp : -cmp;
            });
            asc = !asc;
            rows.forEach(r => tbody.appendChild(r));
        });
    });
})();

document.addEventListener('DOMContentLoaded', () => {
    const crmForm = document.getElementById('crmForm');
    const tableBody = document.getElementById('tableBody');
    const themeBtn = document.getElementById('theme-toggle');

    // 1. MODO OSCURO
    themeBtn.addEventListener('click', () => {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        document.documentElement.setAttribute('data-theme', isDark ? 'light' : 'dark');
        themeBtn.textContent = isDark ? '🌙' : '☀️';
    });

    // 2. DATOS (LocalStorage)
    let clientes = JSON.parse(localStorage.getItem('mis_clientes')) || [];

    function actualizarTodo() {
        localStorage.setItem('mis_clientes', JSON.stringify(clientes));
        renderTable();
        actualizarContadores();
    }

    function renderTable() {
        tableBody.innerHTML = '';
        clientes.forEach((c, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${c.nombre}</td>
                <td>${c.empresa}</td>
                <td>${c.email}</td>
                <td><span class="status-badge ${c.estado.replace(/\s/g, '')}">${c.estado}</span></td>
                <td><button onclick="eliminar(${index})" style="color:red; cursor:pointer;">X</button></td>
            `;
            tableBody.appendChild(row);
        });
    }

    crmForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const nuevo = {
            nombre: document.getElementById('nombre').value,
            empresa: document.getElementById('empresa').value || '---',
            email: document.getElementById('email').value,
            estado: document.getElementById('estado').value
        };
        clientes.push(nuevo);
        crmForm.reset();
        actualizarTodo();
    });

    window.eliminar = (index) => {
        clientes.splice(index, 1);
        actualizarTodo();
    };

    function actualizarContadores() {
        document.getElementById('count-total').textContent = clientes.length;
        document.getElementById('count-leads').textContent = clientes.filter(c => c.estado === 'Lead').length;
        document.getElementById('count-process').textContent = clientes.filter(c => c.estado === 'En proceso').length;
        document.getElementById('count-clients').textContent = clientes.filter(c => c.estado === 'Cliente').length;
    }

    // Buscador
    document.getElementById('search').addEventListener('input', (e) => {
        const busqueda = e.target.value.toLowerCase();
        const filas = tableBody.querySelectorAll('tr');
        filas.forEach(f => {
            f.style.display = f.innerText.toLowerCase().includes(busqueda) ? '' : 'none';
        });
    });

    actualizarTodo(); // Carga inicial
});
       const toggleBtn = document.getElementById('menu-toggle-btn');
        const navMenu = document.getElementById('main-nav-menu');

        toggleBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            // Cambia el ícono del botón
            const icon = toggleBtn.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times'); // 'fa-times' para una 'X' de cerrar
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

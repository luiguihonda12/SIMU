document.addEventListener('DOMContentLoaded', function () {
    /* ======================================================
       MODO OSCURO
       ====================================================== */

    const themeBtn =
        document.getElementById('themeToggleBtn');


    if (themeBtn) {

        themeBtn.addEventListener(
            'click',
            function () {

                const isDark =
                    document.documentElement.classList.toggle(
                        'dark-mode'
                    );


                localStorage.setItem(
                    'simu-theme',
                    isDark ? 'dark' : 'light'
                );

            }
        );

    }



    /* ======================================================
       MENÚ DE USUARIO
       ====================================================== */

    const userMenuBtn =
        document.getElementById('userMenuBtn');

    const userDropdown =
        document.getElementById('userDropdown');


    if (userMenuBtn && userDropdown) {


        /* Abrir / cerrar menú */

        userMenuBtn.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                userDropdown.classList.toggle(
                    'show'
                );

            }
        );


        /* Evitar que un click dentro lo cierre */

        userDropdown.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

            }
        );


        /* Cerrar haciendo click fuera */

        document.addEventListener(
            'click',
            function () {

                userDropdown.classList.remove(
                    'show'
                );

            }
        );


        /* Cerrar con tecla ESC */

        document.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Escape') {

                    userDropdown.classList.remove(
                        'show'
                    );

                }

            }
        );

    }



    /* ======================================================
       MENÚS DESPLEGABLES DEL SIDEBAR
       ====================================================== */

    const dropdownButtons =
        document.querySelectorAll(
            '.sidebar-dropdown-btn'
        );


    dropdownButtons.forEach(
        function (button) {


            button.addEventListener(
                'click',
                function () {


                    const currentDropdown =
                        button.closest(
                            '.sidebar-dropdown'
                        );


                    if (!currentDropdown) {
                        return;
                    }


                    /*
                     * Cerrar los otros menús.
                     */

                    document
                        .querySelectorAll(
                            '.sidebar-dropdown.open'
                        )
                        .forEach(
                            function (dropdown) {

                                if (
                                    dropdown !==
                                    currentDropdown
                                ) {

                                    dropdown.classList.remove(
                                        'open'
                                    );

                                }

                            }
                        );


                    /*
                     * Abrir / cerrar
                     * el menú seleccionado.
                     */

                    currentDropdown.classList.toggle(
                        'open'
                    );

                }
            );

        }
    );



    /* ======================================================
       SIDEBAR EN MÓVILES
       ====================================================== */

    const sidebarToggleBtn =
        document.getElementById(
            'sidebarToggleBtn'
        );


    const sidebar =
        document.querySelector(
            '.app-sidebar'
        );


    const sidebarOverlay =
        document.getElementById(
            'sidebarOverlay'
        );


    if (
        sidebarToggleBtn &&
        sidebar &&
        sidebarOverlay
    ) {


        /* Abrir / cerrar sidebar */

        function cerrarSidebar() {

            sidebar.classList.remove(
                'show'
            );

            sidebarOverlay.classList.remove(
                'show'
            );

            sidebarToggleBtn.setAttribute(
                'aria-expanded',
                'false'
            );

        }


        sidebarToggleBtn.addEventListener(
            'click',
            function () {

                const estaAbierto =
                    sidebar.classList.toggle(
                        'show'
                    );

                sidebarOverlay.classList.toggle(
                    'show',
                    estaAbierto
                );

                sidebarToggleBtn.setAttribute(
                    'aria-expanded',
                    estaAbierto ? 'true' : 'false'
                );

            }
        );


        /* Cerrar sidebar */

        sidebarOverlay.addEventListener(
            'click',
            cerrarSidebar
        );


        /* Cerrar sidebar con la tecla ESC */

        document.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Escape') {

                    cerrarSidebar();

                }

            }
        );


        /* Cerrar al seleccionar una vista */

        const sidebarLinks =
            sidebar.querySelectorAll(
                'a'
            );


        sidebarLinks.forEach(
            function (link) {

                link.addEventListener(
                    'click',
                    cerrarSidebar
                );

            }
        );

    }


    /* ======================================================
       COLAPSAR SIDEBAR (ESCRITORIO)
       ====================================================== */

    const sidebarCollapseBtn =
        document.getElementById(
            'sidebarCollapseBtn'
        );


    if (sidebarCollapseBtn) {

        const rootElement =
            document.documentElement;

        const sidebarCollapseIcon =
            sidebarCollapseBtn.querySelector('i');


        function aplicarEstadoSidebar(colapsado) {

            rootElement.classList.toggle(
                'sidebar-collapsed',
                colapsado
            );

            sidebarCollapseBtn.setAttribute(
                'aria-expanded',
                colapsado ? 'false' : 'true'
            );

            sidebarCollapseBtn.setAttribute(
                'aria-label',
                colapsado ? 'Mostrar menú' : 'Ocultar menú'
            );

            sidebarCollapseBtn.setAttribute(
                'title',
                colapsado ? 'Mostrar menú' : 'Ocultar menú'
            );


            if (sidebarCollapseIcon) {

                sidebarCollapseIcon.className = colapsado
                    ? 'fas fa-chevron-right'
                    : 'fas fa-chevron-left';

            }

        }


        /* Restaurar el estado guardado */

        aplicarEstadoSidebar(
            rootElement.classList.contains(
                'sidebar-collapsed'
            )
        );


        sidebarCollapseBtn.addEventListener(
            'click',
            function () {

                const colapsado =
                    !rootElement.classList.contains(
                        'sidebar-collapsed'
                    );

                aplicarEstadoSidebar(colapsado);

                localStorage.setItem(
                    'simu-sidebar-collapsed',
                    colapsado ? '1' : '0'
                );

            }
        );


        /* Mostrar el nombre de cada opción al pasar el mouse
           cuando el sidebar está colapsado. */

        document
            .querySelectorAll(
                '.sidebar-dropdown-btn, .sidebar-subitem, .nav-item-link, .sidebar-empty-item'
            )
            .forEach(
                function (elemento) {

                    const etiqueta = elemento
                        .textContent
                        .replace(/\s+/g, ' ')
                        .trim();


                    if (etiqueta !== '' && !elemento.title) {

                        elemento.title = etiqueta;

                    }

                }
            );

    }


});


/* ======================================================
   REGISTRO GUIADO
   ====================================================== */

/*
 * Avanza el flujo guiado de registro.
 * En el Paso 1 redirige al formulario completo de creación de usuario.
 */
function siguientePaso() {

    window.location.href = 'index.php?pg=creaUsu';

}

//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO carrusel .JS ----------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO CARRUSEL

    //sin funcion
    

// TITULO BOTONES

    function setTitulosBotones(prevBtn, nextBtn) {
        // Asigna el atributo 'title' al botón anterior
        if (prevBtn) prevBtn.title = "Anterior";
        // Asigna el atributo 'title' al botón siguiente
        if (nextBtn) nextBtn.title = "Siguiente";
    }


// TITULO PAGINADOR

    function setTitulosPaginador(dots) {
        // Recorre cada punto del paginador y le asigna un título con el número de imagen
        dots.forEach((dot, i) => {
            dot.title = `Ir a la imagen ${i + 1}`;
        });
    }

    // Espera a que el DOM esté completamente cargado
    document.addEventListener('DOMContentLoaded', function () {
        // Selecciona todos los elementos de imagen del carrusel
        const items = document.querySelectorAll('.carrusel_item');
        // Selecciona el botón de anterior
        const prevBtn = document.querySelector('.carrusel_prev');
        // Selecciona el botón de siguiente
        const nextBtn = document.querySelector('.carrusel_next');
        // Selecciona el contenedor del paginador
        const paginador = document.querySelector('.carrusel_paginador');
        // Variable para guardar el índice actual
        let current = 0;
        // Variable para el intervalo automático
        let intervalId;
        // Verifica que existan los elementos necesarios
        if (items.length && paginador && prevBtn && nextBtn) {
            // Limpia el contenido del paginador
            paginador.innerHTML = '';
            // Crea los puntos del paginador según la cantidad de imágenes
            items.forEach((_, i) => {
                const dot = document.createElement('span'); // Crea un punto
                dot.classList.add('paginador_dot'); // Le agrega la clase
                if (i === 0) dot.classList.add('active'); // Activa el primer punto
                paginador.appendChild(dot); // Lo agrega al paginador
            });
            // Selecciona todos los puntos del paginador
            const dots = document.querySelectorAll('.paginador_dot');
            // Asigna títulos a los botones
            setTitulosBotones(prevBtn, nextBtn);
            // Asigna títulos a los puntos del paginador
            setTitulosPaginador(dots);
            // Muestra la imagen y el punto activo según el índice
            function showItem(index) {
                items.forEach((item, i) => {
                    item.classList.toggle('active', i === index); // Activa solo el actual
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === index); // Activa solo el punto actual
                });
                current = index; // Actualiza el índice actual
            }
            // Muestra la siguiente imagen
            function nextItem() {
                let next = (current + 1) % items.length; // Calcula el siguiente índice
                showItem(next); // Muestra la imagen correspondiente
            }
            // Muestra la imagen anterior
            function prevItem() {
                let prev = (current - 1 + items.length) % items.length; // Calcula el índice anterior
                showItem(prev); // Muestra la imagen correspondiente
            }
            // Reinicia el intervalo automático del carrusel
            function resetInterval() {
                clearInterval(intervalId); // Limpia el intervalo anterior
                intervalId = setInterval(nextItem, 5000); // Inicia uno nuevo cada 5 segundos
            }
            // Evento al hacer clic en el botón anterior
            prevBtn.addEventListener('click', () => {
                prevItem(); // Muestra la imagen anterior
                resetInterval(); // Reinicia el intervalo
            });
            // Evento al hacer clic en el botón siguiente
            nextBtn.addEventListener('click', () => {
                nextItem(); // Muestra la siguiente imagen
                resetInterval(); // Reinicia el intervalo
            });
            // Evento al hacer clic en un punto del paginador
            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    showItem(i); // Muestra la imagen correspondiente al punto
                    resetInterval(); // Reinicia el intervalo
                });
            });
            // Inicia el intervalo automático del carrusel
            intervalId = setInterval(nextItem, 5000);
        }
    });



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN carrusel .JS -----------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 

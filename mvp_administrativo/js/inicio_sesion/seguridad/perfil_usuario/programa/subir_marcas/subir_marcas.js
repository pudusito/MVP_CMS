
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO subir_marcas .JS ------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



/* TITULO MODULO SUBIR MARCAS SECCION BOTONES */

    document.addEventListener('DOMContentLoaded', function () {

        // obtiene la referencia del id del html del boton, titulo y caja de la seccion seleccionar
        const botonSeleccionar = document.getElementById('seccionSeleccionarMarcas');
        const tituloSeleccionar = document.getElementById('tituloSeleccionarMarca');
        const cajasSeleccionar = document.getElementById('seleccionarMarcaCaja');

        // obtiene la referencia del id del html del boton, titulo y caja de la seccion agregar
        const botonAgregar = document.getElementById('seccionAgregarMarcas');
        const tituloAgregar = document.getElementById('tituloAgregarMarca');
        const cajaAgregar = document.getElementById('agregarMarcaCaja');

        // obtiene la referencia del id del html del boton, titulo y caja de la seccion modificar
        const botonModificar = document.getElementById('seccionModificarMarcas');
        const tituloModificar = document.getElementById('tituloModificarMarca');
        const buscarMarca = document.getElementById('buscarMarca');
        const cajaModificar = document.getElementById('modificarMarcaCaja');



        // Lógica para mostrar la sección según el parámetro 'seccion' en la URL
        function mostrarSeccion() {
            // Obtiene el valor del parámetro 'seccion' de la URL
            const params = new URLSearchParams(window.location.search);
            // Si no hay parámetro, por defecto es 'seleccionar'
            const seccion = params.get('seccion') || 'seleccionar';


            // si el valor del parametro es 'agregar' muestra la seccion agregar
            if (seccion === 'agregar') {
                if (tituloAgregar) tituloAgregar.style.display = 'flex';
                if (cajaAgregar) cajaAgregar.style.display = 'flex';

            // si el valor del parametro es 'modificar' muestra la seccion modificar
            } else if (seccion === 'modificar') {
                if (tituloModificar) tituloModificar.style.display = 'flex';
                if (cajaModificar) cajaModificar.style.display = 'flex';
                if (buscarMarca) buscarMarca.style.display = 'flex';

            // si el valor del parametro es 'seleccionar' muestra la seccion seleccionar
            } else {
                // Por defecto muestra seleccionar
                if (tituloSeleccionar) tituloSeleccionar.style.display = 'flex';
                if (cajasSeleccionar) cajasSeleccionar.style.display = 'flex';
            }
        }

        mostrarSeccion();


    /* TITULO BOTON SECCION SELECCIONAR MARCA */
    
        // Al hacer click en "Seleccionar Marcas"
        botonSeleccionar.addEventListener('click', function () {
            // Crea una nueva URL basada en la actual
            const url = new URL(window.location.href);
            // Establece el parámetro 'seccion' a 'seleccionar'
            url.searchParams.set('seccion', 'seleccionar');
            // Redirige a la nueva URL
            window.location.href = url.toString();
        });
    
    /* TITULO BOTON SECCION AGREGAR MARCA */
    
        // Al hacer clic en "Agregar Marcas"
        botonAgregar.addEventListener('click', function () {
            // Crea una nueva URL basada en la actual
            const url = new URL(window.location.href);
            // Establece el parámetro 'seccion' a 'agregar'
            url.searchParams.set('seccion', 'agregar');
           // Redirige a la nueva URL
            window.location.href = url.toString();
        });
    
    /* TITULO BOTON SECCION MODIFICAR MARCA */
    
        // Al hacer clic en "Modificar Marcas"
        botonModificar.addEventListener('click', function () {
            // Crea una nueva URL basada en la actual
            const url = new URL(window.location.href);
            // Establece el parámetro 'seccion' a 'modificar'
            url.searchParams.set('seccion', 'modificar');
            // Redirige a la nueva URL
            window.location.href = url.toString();
        });

    });


    
//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN subir_marcas .JS -------------------------------------
//  ------------------------------------------------------------------------------------------------------------- 

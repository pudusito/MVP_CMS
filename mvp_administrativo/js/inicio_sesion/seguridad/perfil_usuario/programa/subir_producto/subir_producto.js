
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO subir_producto .JS ----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 



// TITULO SECCION DE BOTONES 

document.addEventListener('DOMContentLoaded', function () {

    const btnAgregar = document.getElementById('agregarProducto');

    const btnModificar = document.getElementById('modificarProducto');


// TITULO BOTON SECCION AGREGAR PRODUCTO 
    if (btnAgregar) {
        btnAgregar.addEventListener('click', function (e) {
            e.preventDefault();
            const url = new URL(window.location.href);
            url.searchParams.set('seccion', 'agregar');
            window.location.href = url.toString();
        });
    }

// TITULO BOTON SECCION MODIFICAR PRODUCTO 
    if (btnModificar) {
        btnModificar.addEventListener('click', function (e) {
            e.preventDefault();
            const url = new URL(window.location.href);
            url.searchParams.set('seccion', 'modificar');
            window.location.href = url.toString();
        });
    }

});


// TITULO TITULO SECCION AGREGAR PRODUCTO

    // sin funcion


// TITULO TITULO SECCION MODIFICAR PRODUCTO

    // sin funcion



//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN subir_producto .JS -----------------------------------
//  ------------------------------------------------------------------------------------------------------------- 

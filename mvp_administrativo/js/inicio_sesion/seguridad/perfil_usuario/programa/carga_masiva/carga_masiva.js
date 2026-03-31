
//  -------------------------------------------------------------------------------------------------------------
//  ------------------------------------------------ INICIO carga_masiva .JS ------------------------------------
//  -------------------------------------------------------------------------------------------------------------


// TITULO PHP CONSULTA PRODUCTOS 

    // sin funcion


// TITULO PHP CONSULTA IMAGENES

    // sin funcion

    
// TITULO CARGA MASIVA

    // sin funcion


// TITULO INSTRUCCIONES PRODUCTOS

    // funcion para mostrar nombre del archivo CSV seleccionado
    document.addEventListener('DOMContentLoaded', function() {
        const inputCsv = document.querySelector('input[name="plantilla"]');
        if (inputCsv) {
            inputCsv.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    alert('Archivo seleccionado: ' + file.name);
                }
            });
        }
    
        // validar extensión antes de enviar el formulario de productos
        const formCsv = document.querySelector('form[method="POST"][enctype="multipart/form-data"]');
        if (formCsv && inputCsv) {
            formCsv.addEventListener('submit', function(e) {
                const file = inputCsv.files[0];
                if (!file) {
                    alert('Debes seleccionar un archivo CSV.');
                    e.preventDefault();
                    return;
                }
                if (!file.name.toLowerCase().endsWith('.csv')) {
                    alert('El archivo debe ser .csv');
                    e.preventDefault();
                }
            });
        }
    });

    // funcion para mostrar nombre del archivo en un span
    document.addEventListener('DOMContentLoaded', function() {
        const inputCsv = document.getElementById('csvInput');
        const fileNameSpan = document.getElementById('csvFileName');
        if (inputCsv) {
            inputCsv.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    fileNameSpan.textContent = 'Archivo seleccionado: ' + file.name;
                } else {
                    fileNameSpan.textContent = '';
                }
            });
        }
    });


// TITULO INSTRUCCIONES IMAGENES

    // funcion para mostrar solo el nombre de la carpeta seleccionada en un span y guardar carpeta raiz
    document.addEventListener('DOMContentLoaded', function() {
        const inputImgs = document.getElementById('imagenesInput');
        const fileNameSpan = document.getElementById('imagenesFileName');

        if (inputImgs) {
            inputImgs.addEventListener('change', function() {
                const firstFile = this.files && this.files.length > 0 ? this.files[0] : null;

                if (firstFile) {
                    // toma la carpeta raiz desde webkitRelativePath (ej: presion_imagenes/foto1.png)
                    const relPath = firstFile.webkitRelativePath || '';
                    const carpetaRaiz = relPath ? relPath.split(/[\/\\]/)[0] : '';

                    // mostrar solo el nombre de la carpeta
                    fileNameSpan.textContent = carpetaRaiz || '';

                } else {
                    fileNameSpan.textContent = '';
                }
            });
        }
    });


    
//  -------------------------------------------------------------------------------------------------------------
//  -------------------------------------------------- FIN carga_masiva .JS -------------------------------------
//  -------------------------------------------------------------------------------------------------------------

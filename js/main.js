document.addEventListener('DOMContentLoaded', function () {

    console.log('main.js cargado');

    const msgArchivo = document.querySelector('#msgArchivo');
    if (msgArchivo == null) {
        console.log('el mensaje es nulo');
    } else {
        console.log('Mensaje de archivo generado:', msgArchivo.textContent.trim());
    }

});
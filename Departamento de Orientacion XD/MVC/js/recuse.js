/* lista de menu sidebar*/
const btnList = document.getElementById('btn-list');
const balloon = document.getElementById('list-balloon');

btnList.addEventListener('click', (e) => {
    e.stopPropagation();
    e.preventDefault();
    balloon.classList.toggle('active');
    balloon.classList.toggle('hidden');
});

document.addEventListener('click', (e) => {
    if (!balloon.contains(e.target) && e.target !== btnList) {
        balloon.classList.remove('active');
        balloon.classList.add('hidden');
    }
});

/* menu de usuario */
function toggleMenu() {
    document.getElementById("dropdown").classList.toggle("show");
}

/* grafica del administracion */
window.onclick = function(event) {
    if (!event.target.closest('.user_menu')) {
        document.getElementById("dropdown").classList.remove("show");
    }
}

function actualizarGrafico(valor) {
    const grafico = document.querySelector('.pie-chart');
    grafico.style.setProperty('--porcentaje', valor + '%');
}

// Ejemplo: lo pones al 45%
actualizarGrafico(45);
function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = "flex";
        
        document.body.style.overflow = "hidden";
    }
}


 
function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.style.display = "none";
        document.body.style.overflow = "auto";
    }
}

/*************************************************************/

document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menu-toggle');
    const menuIcon = document.getElementById('menu-icon');
    const sidebar = document.querySelector('.sidebar');

    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation(); 
            sidebar.classList.toggle('active');
            
            // Animación del icono: Cambia de hamburguesa a X
           if (sidebar.classList.contains('active')) {
                menuIcon.innerText = 'close';
            } else {
                menuIcon.innerText = 'menu';
            }
        });

        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                sidebar.classList.remove('active');
                menuIcon.innerText = 'menu';
            }
        });
    }
    //*********************************************
    function validarTelefono() {
    const telefono = document.getElementById('telefono').value;
    
    if (telefono.length !== 8) {
        alert("El número de teléfono debe tener exactamente 8 dígitos.");
        return false;
    }
    return true;
}

});

document.addEventListener("DOMContentLoaded", function() {

    const alertas = document.querySelectorAll('.alert'); 

    alertas.forEach(function(alerta) {
        setTimeout(function() {
            alerta.style.transition = "opacity 0.5s ease";
            alerta.style.opacity = "0";
            
            setTimeout(function() {
                alerta.remove();
            }, 500);
            
        }, 5000); //5 segundos
    });
});

//*********************************************************/
document.addEventListener("DOMContentLoaded", function() {
    const menuToggle = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");

    if (menuToggle && sidebar) {
        let menuAbierto = false;

        menuToggle.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation(); 
            
            if (!menuAbierto) {
                sidebar.style.setProperty("transform", "translateX(0px)", "important");
                menuAbierto = true;
            } else {
                sidebar.style.setProperty("transform", "translateX(-100%)", "important");
                menuAbierto = false;
            }
        });

        document.addEventListener("click", function(e) {
            if (menuAbierto && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.style.setProperty("transform", "translateX(-100%)", "important");
                menuAbierto = false;
            }
        });

        const menuLinks = document.querySelectorAll('.sidebar-menu a');
        menuLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992) {
                    sidebar.style.setProperty("transform", "translateX(-100%)", "important");
                    menuAbierto = false;
                }
            });
        });
    }
});


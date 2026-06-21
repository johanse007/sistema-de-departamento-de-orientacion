document.addEventListener("DOMContentLoaded", function() {
    const formulario = document.getElementById("formulario-login");
    const campoUsuario = document.getElementById("usuario");
    const campoClave = document.getElementById("clave");

    let contenedorGlobos = document.getElementById("contenedor-globos-dinamicos");
    if (!contenedorGlobos) {
        contenedorGlobos = document.createElement("div");
        contenedorGlobos.id = "contenedor-globos-dinamicos";
        contenedorGlobos.className = "globo-container";

        Object.assign(contenedorGlobos.style, {
            position: "fixed",
            top: "20px",
            right: "20px",
            zIndex: "9999",
            display: "flex",
            flexDirection: "column",
            gap: "10px",
            maxWidth: "350px"
        });
        document.body.appendChild(contenedorGlobos);
    }

    window.mostrarGlobo = function(mensaje, tipo = "error") {
        const globo = document.createElement("div");
        globo.className = `globo-notificacion globo-${tipo}`;

        Object.assign(globo.style, {
            padding: "15px 20px",
            borderRadius: "8px",
            color: "#ffffff",
            fontFamily: "Arial, sans-serif",
            fontSize: "14px",
            boxShadow: "0 4px 12px rgba(0,0,0,0.15)",
            display: "flex",
            justifyContent: "between",
            alignItems: "center",
            cursor: "pointer",
            transition: "opacity 0.3s ease, transform 0.3s ease",
            transform: "translateY(-10px)",
            opacity: "0"
        });

        if (tipo === "error") {
            globo.style.backgroundColor = "#e74c3c";
            globo.style.borderLeft = "5px solid #c0392b";
        } else if (tipo === "advertencia") {
            globo.style.backgroundColor = "#e67e22";
            globo.style.borderLeft = "5px solid #d35400";
        } else {
            globo.style.backgroundColor = "#2ecc71";
            globo.style.borderLeft = "5px solid #27ae60";
        }

        globo.innerHTML = `
            <div class="globo-contenido" style="flex-grow: 1; margin-right: 15px;">
                <strong>${tipo.toUpperCase()}:</strong> ${mensaje}
            </div>
            <span class="globo-cerrar" style="font-weight: bold; font-size: 16px; opacity: 0.7;">&times;</span>
        `;

        contenedorGlobos.appendChild(globo);

        setTimeout(() => {
            globo.style.transform = "translateY(0)";
            globo.style.opacity = "1";
        }, 50);

        const removerGlobo = () => {
            globo.style.transform = "translateY(-10px)";
            globo.style.opacity = "0";
            setTimeout(() => globo.remove(), 300);
        };

        globo.addEventListener("click", removerGlobo);

        setTimeout(removerGlobo, 4000);
    };

    if (formulario && campoUsuario && campoClave) {
        formulario.addEventListener("submit", function(evento) {
            let errores = [];

            const usuarioVal = campoUsuario.value.trim();
            if (usuarioVal === "") {
                errores.push("El campo de usuario es obligatorio.");
            } else if (usuarioVal.length < 3) {
                errores.push("El usuario debe tener al menos 3 caracteres.");
            }

            const claveVal = campoClave.value.trim();
            if (claveVal === "") {
                errores.push("La contraseña es obligatoria.");
            } else if (claveVal.length < 4) {
                errores.push("La contraseña debe tener al menos 4 caracteres.");
            }

            if (errores.length > 0) {
                evento.preventDefault();
                errores.forEach(function(error) {
                    window.mostrarGlobo(error, "advertencia");
                });
            }
        });
    }
});
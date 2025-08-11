

async function cargarRegistros() {
    try {
        const request = await fetch("controller/mostrar.php");
        const data = await request.json();
        const tbody = document.querySelector("#table-persona tbody");
        tbody.innerHTML = "";
        data.forEach(registro => {
                        const fila = document.createElement('tr');
                        fila.innerHTML = `
                        <td>${registro.id_persona}</td>
                        <td>${registro.nombre}</td>
                        <td>${registro.dni}</td>
                        <td>${registro.fec_nac}</td>
                        <td>${registro.conformidad ? 'Sí' : 'No'}</td>
                        <td>
                        <button name="actualizar" value="${registro.id_persona}" class="btn btn-primary btn-sm">Actualizar</button>
                        <button name="eliminar" value="${registro.id_persona}" class="btn btn-danger btn-sm">Eliminar</button>
                        </td>
                        `;
                        tbody.appendChild(fila);
                        });
    } catch (error) {
        
    }

}

cargarRegistros();

document.querySelector("#form-persona").addEventListener("submit", async (event) => {
    try {
        event.preventDefault();
        const formTemplate = event.target;
        const data = {
            nombre: formTemplate.name.value,
            dni: formTemplate.dni.value.trim(),
            fec_nac: formTemplate.fec_nac.value,
            conformidad: formTemplate.conformidad.checked
        }

       

        if(isNaN(data.dni) || data.dni == "" || data.dni.length <= 7){
            throw new Error("Ingresa un DNI válido");
        } 

        const request = await fetch("controller/agregar.php", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const response = await request.json();
        cargarRegistros();

        Swal.fire({
            title: "Se guardo correctamente",
            icon: "success",
            showConfirmButton: false,
            timer: 1200
        });

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: error.message,
        });
    }

})


document.querySelector("#table-persona tbody").addEventListener("click", async (event) => {
    const btn = event.target;
    const data = {
        id_persona : btn.value
    }

    if (btn.name === "actualizar") {
        const request = await fetch("controller/obtenerdato.php", {
            method: "POST",
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });

        const response = await request.json();
        let nombre, dni, nacimiento;
        response.forEach(datos => {
            nombre = datos.nombre;
            dni = datos.dni;
            nacimiento = datos.fec_nac;
        })
        Swal.fire({
            title: `<h2>Actualizar Cliente</h2>`,
            html: `
            <div class="container text-start">
                <form id="form-persona-update">
                    <div class="mb-3 row">
                        <div class="col-md-8">
                            <label for="nombreu" class="form-label">Nombre</label>
                            <input type="text" name="nameu" id="nombreu" class="form-control" value="${nombre}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-auto">
                            <label for="dniu" class="form-label">DNI</label>
                            <input type="text" name="dniu" id="dniu" class="form-control" value="${dni}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-auto">
                            <label for="nacu" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fec_nacu" id="nacu" class="form-control" value="${nacimiento}">
                        </div>    
                    </div>
                </form>
            </div>
            `,
            showCancelButton: true,
            cancelButtonText: "Cancelar",
            confirmButtonText: 'Actualizar',
            customClass: {confirmButton: "btn btn-success",cancelButton: "btn btn-danger"}
        }).then((result) => {
            if(result.value){
                 const formUpdate = document.querySelector("#form-persona-update");
                 const datosFormulario = {
                    nombre: formUpdate.nombreu.value,
                    dni: formUpdate.dniu.value,
                    fec_nac: formUpdate.nacu.value
                 }
                 const datosActualizar = {...data, ...datosFormulario};
                fetch("controller/actualizar.php", {
                    method: "POST",
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(datosActualizar)
                }).then(result => result.json())
                .then(data => {
                    if (data) {
                            Swal.fire({
                            icon: "success",
                            title: "Registro Actualizado",
                            showConfirmButton: false,
                            timer: 1200
                            });
                            cargarRegistros();
                    }
                });
            }
        });
        
    } else if(btn.name === "eliminar"){
        const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger"
        },
        });
        swalWithBootstrapButtons.fire({
        title: "¿Deseas eliminar?",
        text: "¡No podrás revertir esto!",
        icon: "warning",
        showCancelButton: true,
        cancelButtonText: "Cancelar",
        confirmButtonText: "Confirmar",
        }).then((result) => {
        if (result.isConfirmed) {
            fetch("controller/eliminar.php", {
                method: "POST",
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data) 
            }).then(result => result.json())
            .then(data=>{
                if (data) {
                    swalWithBootstrapButtons.fire({
                    title: "¡Eliminado!",
                    text: "Registro Eliminado",
                    icon: "success"
                    });
                    cargarRegistros();
                }
            })
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            swalWithBootstrapButtons.fire({
            title: "Cancelado",
            text: "No se completo la operación",
            icon: "error"
            });
        }
        });
    }
});





    
    


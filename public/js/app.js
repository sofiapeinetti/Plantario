$(document).ready(function() {
    
    console.log("Plantario listo");

    let editingPlantId = null;

    function loadPlants() {
        // Solicitar plantas al backend mediante AJAX
        $.ajax({
            url: '/api/plants.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    renderPlants(data.data);
                } else {
                    console.error(data.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error en la petición:", status, error);
                console.error("Respuesta del servidor:", xhr.responseText);
            }
        });   
    }

    function renderPlants(plants) {
        // Recibir el listado y generar las tarjetas

        $("#recent-plants").empty();
        if (plants.length === 0) {
            $("#recent-plants").append("<p>No hay plantas disponibles.</p>");
            return;
        } else {
             plants.forEach(function(plant) {
                console.log("Renderizando planta:", plant);
                var plantCard = `
                        <div class="card plant-card">

                            <img src="/images/generic_plant.jpg" class="card-img-top plant-card-image" alt="${plant.name}">

                            <div class="card-body">
                                <h5 class="card-title">${plant.name}</h5>
                                <p class="plant-scientific"> ${plant.scientific_name || ""} </p>

                                <div class="plant-info">
                                    <span>☀️ ${plant.light || "Sin especificar"}</span>
                                    <span>🗓️ Cada ${plant.watering_frequency || "-"} días</span>
                                </div>

                                ${plant.group_name ? `
                                    <span class="plant-group">${plant.group_name}</span>
                                ` : ""}

                            </div>
                            <div class="plant-actions">
                                <button class="btn btn-sm btn-outline-primary btn-edit-plant"
                                        data-id="${plant.id}">
                                    <i class="bi bi-pencil"></i> Modificar
                                </button>

                                <button class="btn btn-sm btn-outline-danger btn-delete-plant"
                                        data-id="${plant.id}">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </div>
                        </div>
                `;
                $("#recent-plants").append(plantCard);
            });
        }
       
    }


    function loadGroups() {
        $("#group_id").empty();
        $("#group_id").append(
            $("<option>", { value: "", text: "Sin grupo" })
        );
        $.ajax({
            url: '/api/groups.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    data.data.forEach(function(group) {
                        $("#group_id").append(
                            $("<option>", {value: group.id, text: group.name})
                        );
                    });
                } else {
                    console.error(data.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error en la petición:", status, error);
                console.error("Respuesta del servidor:", xhr.responseText);
            }
        });
    }

    // agregar planta
    $("#add-plant-form").on("submit", function(event) {

        // Evitar que el navegador recargue la página
        event.preventDefault();

        if (editingPlantId === null) {

            // Obtego los campos del form
            const formData = $(this).serializeArray();

            // array a objeto
            const plantData = {};

            $.each(formData, function(index, field) {
                plantData[field.name] = field.value;
            });

            // Enviar los datos al backend
            $.ajax({
                url: "/api/plants.php",
                type: "POST",
                contentType: "application/json",
                dataType: "json",
                data: JSON.stringify(plantData),

                success: function(response) {
                    if (response.success) {
                        // Cerrar el modal
                        const modalElement = document.getElementById("modal-add-plant");
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        modal.hide();

                        // Limpiar el form
                        $("#add-plant-form")[0].reset();

                        // Actualizar la colección
                        loadPlants();

                    } else {
                        console.error("No se pudo guardar:", response.message);
                    }
                },

                error: function(xhr, status, error) {
                    console.error("Error al guardar la planta:", status, error);
                    console.error("Respuesta del servidor:", xhr.responseText);
                }
            });
        }

    });


    // ELIMINAR PLANTA
    $("#recent-plants").on("click", ".btn-delete-plant", function() {
        const plantId = $(this).data("id");
        if (confirm("¿Estás seguro de que deseas eliminar esta planta?")) {
            $.ajax({
                url: `/api/plants.php?id=${plantId}`,
                type: "DELETE",
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        loadPlants();
                    } else {
                        console.error("No se pudo eliminar:", response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error al eliminar la planta:", status, error);
                    console.error("Respuesta del servidor:", xhr.responseText);
                }
            });
        }
    });


    // MODIFICAR PLANTA
    $("#recent-plants").on("click", ".btn-edit-plant", function() {
        const plantId = $(this).data("id");
        editingPlantId = plantId;

        // Obtener los datos de la planta desde el backend
        $.ajax({
            url: `/api/plants.php?id=${plantId}`,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    const plant = response.data;
                    $("#add-plant-form input[name='name']").val(plant.name);
                    $("#add-plant-form input[name='scientific_name']").val(plant.scientific_name);
                    $("#add-plant-form select[name='light']").val(plant.light);
                    console.log("luz de la planta:", plant.light);
                    $("#add-plant-form input[name='water']").val(plant.water);
                    $("#add-plant-form input[name='watering_frequency']").val(plant.watering_frequency);
                    $("#add-plant-form input[name='last_watered']").val(plant.last_watered);
                    $("#add-plant-form textarea[name='description']").val(plant.description);
                    $("#add-plant-form textarea[name='nutrients']").val(plant.nutrients);
                    console.log("nutrientes de la planta:", plant.nutrients);
                    $("#add-plant-form select[name='status']").val(plant.status);
                    $("#add-plant-form select[name='group_id']").val(plant.group_id);

                    // Mostrar el modal
                    const modal = new bootstrap.Modal(
                        document.getElementById("modal-add-plant")
                    );
                    modal.show();
                } else {
                    console.error("No se pudo obtener la planta:", response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error al obtener la planta:", status, error);
                console.error("Respuesta del servidor:", xhr.responseText);
            }
        });
    });

    // Guardar cambios de la planta editada
    $("#add-plant-form").on("submit", function(event) {
        event.preventDefault();

        if (editingPlantId) {
            const formData = $(this).serializeArray();
            const plantData = {};

            $.each(formData, function(index, field) {
                plantData[field.name] = field.value;
            });

            $.ajax({
                url: `/api/plants.php?id=${editingPlantId}`,
                type: "PUT",
                contentType: "application/json",
                dataType: "json",
                data: JSON.stringify(plantData),
                success: function(response) {
                    if (response.success) {
                        const modalElement = document.getElementById("modal-add-plant");
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        modal.hide();

                        $("#add-plant-form")[0].reset();
                        editingPlantId = null;

                        loadPlants();

                    } else {
                        console.error("No se pudo actualizar la planta:", response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error al actualizar la planta:", status, error);
                    console.error("Respuesta del servidor:", xhr.responseText);
                }
            });
        }
    });

                    

    // Eventos
    $("#btn-add-plant").on("click", function() {
        editingPlantId = null;
        $("#add-plant-form")[0].reset();
        const modal = new bootstrap.Modal(
            document.getElementById("modal-add-plant")
        );
        modal.show();
    });

    // Inicializacion
    loadPlants();
    loadGroups();

});

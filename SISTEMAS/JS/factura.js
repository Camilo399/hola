document.addEventListener('DOMContentLoaded', function() {
    
    // ===============================================
    // LÓGICA DE BÚSQUEDA DE JUGADOR (AJAX)
    // ===============================================
    const inputBuscarJugador = document.getElementById('buscar_jugador');
    const inputIdJugadorSeleccionado = document.getElementById('id_jugador_seleccionado');
    const divResultado = document.getElementById('jugador_resultado');
    
    function limpiarSeleccionJugador() {
        inputIdJugadorSeleccionado.value = '';
        divResultado.style.display = 'none';
        divResultado.innerHTML = '';
        inputIdJugadorSeleccionado.setAttribute('required', 'required'); 
    }
    
    limpiarSeleccionJugador(); 

    inputBuscarJugador.addEventListener('input', function() {
        const query = this.value.trim();
        divResultado.style.display = 'none';
        
        if (query.length < 3) {
            limpiarSeleccionJugador();
            return;
        }

        fetch(`buscar_jugador.php?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                let html = '';
                if (data.length > 0) {
                    html += '<p>Selecciona un jugador:</p><ul>';
                    data.forEach(jugador => {
                        html += `<li style="cursor: pointer; padding: 5px; border-bottom: 1px dotted #ccc;" 
                                   data-id="${jugador.id_jugador}" 
                                   data-nombre="${jugador.nombre}">
                                   <strong>${jugador.nombre}</strong> (ID: ${jugador.identificacion_jugador})
                                 </li>`;
                    });
                    html += '</ul>';
                    divResultado.innerHTML = html;
                    divResultado.style.display = 'block';

                    divResultado.querySelectorAll('li').forEach(item => {
                        item.addEventListener('click', function() {
                            const id = this.getAttribute('data-id');
                            const nombre = this.getAttribute('data-nombre');
                            
                            inputIdJugadorSeleccionado.value = id;
                            inputIdJugadorSeleccionado.removeAttribute('required');
                            
                            inputBuscarJugador.value = nombre;
                            divResultado.innerHTML = `<i class="fas fa-check-circle" style="color:#2ecc71;"></i> Jugador Seleccionado: <strong>${nombre}</strong>`;
                            
                            divResultado.style.display = 'block'; 
                        });
                    });

                } else {
                    limpiarSeleccionJugador();
                    divResultado.innerHTML = '<i class="fas fa-exclamation-triangle"></i> No se encontraron jugadores.';
                    divResultado.style.display = 'block'; 
                }
            })
            .catch(error => {
                console.error('Error en la búsqueda:', error);
                limpiarSeleccionJugador();
            });
    });

    // ===============================================
    // LÓGICA DE DETALLE DE ÍTEMS (Existente)
    // ===============================================
    const detalleItems = document.getElementById('detalle-items');
    const btnAgregarItem = document.getElementById('agregar-item');
    const totalFinalInput = document.getElementById('total_final');

    function calcularTotal() {
        let total = 0;
        document.querySelectorAll('.item-line').forEach(linea => {
            const precioInput = linea.querySelector('input[name="precio_unitario[]"]');
            const cantidadInput = linea.querySelector('input[name="cantidad[]"]');
            
            const precio = parseFloat(precioInput.value) || 0;
            const cantidad = parseInt(cantidadInput.value) || 0;
            
            total += precio * cantidad;
        });
        
        totalFinalInput.value = total.toFixed(2);
    }

    function agregarListenersALinea(linea) {
        linea.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('input', calcularTotal);
        });

        const btnRemover = linea.querySelector('.btn-remove-item');
        if (btnRemover) {
            btnRemover.addEventListener('click', function() {
                linea.remove();
                calcularTotal();
                if (detalleItems.children.length === 0) {
                    agregarItem(); 
                }
            });
        }
    }

    function agregarItem() {
        const nuevaLinea = document.createElement('div');
        nuevaLinea.className = 'item-line';
        nuevaLinea.innerHTML = `
            <label>Descripción:</label>
            <input type="text" name="descripcion[]" required placeholder="Ej: Mensualidad">
            
            <label>Precio Unitario:</label>
            <input type="number" name="precio_unitario[]" step="0.01" required value="0.00">
            
            <label>Cantidad:</label>
            <input type="number" name="cantidad[]" step="1" required value="1">
            
            <button type="button" class="btn-remove-item"><i class="fas fa-times"></i></button>
        `;
        detalleItems.appendChild(nuevaLinea);
        agregarListenersALinea(nuevaLinea);
        calcularTotal();
    }

    btnAgregarItem.addEventListener('click', agregarItem);

    document.querySelectorAll('.item-line').forEach(agregarListenersALinea);

    calcularTotal();
});
<?php
include_once 'header.php';
?>
<div>
     <!-- ACCIONES -->
    <button class="nuevito">Cargar varios</button>
    
    <form>


        <input type="text" placeholder="*Personal" required>
        <input type="text" placeholder="*Periodo" required>
        <input type="number" placeholder="*Cant. horas" required>
        <input type="number" placeholder="*Precio Unitario" required>
        <input type="text" placeholder="Cant. horas especiales">
        <input type="number" placeholder="Precio Especial">
        <input type="date" placeholder="*Fecha de Pago" required>
        <select required>
            <option value="">*Forma de Pago</option>
            <option>Transferencia</option>
            <option>Efectivo</option>
        </select>


        <button>Crear</button>

    </form>
</div>
<?php
include_once 'recibos.php';
include_once 'footer.php';
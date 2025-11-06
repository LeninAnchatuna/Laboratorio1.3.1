<?php
// index.php - Formulario para registrar sitios turísticos de Ecuador (método GET)
// Nota: los formularios que suben archivos deben usar method="post" y enctype="multipart/form-data".
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
$submitted = !empty($_GET);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width,initial-scale=1" />
	<title>Registro de Sitios Turísticos - Ecuador</title>
	<style>
		body{font-family:Segoe UI,Arial,Helvetica,sans-serif;max-width:900px;margin:24px auto;padding:0 16px;color:#222}
		label{display:block;margin-top:12px;font-weight:600}
		input[type=text], input[type=email], input[type=date], select, textarea{width:100%;padding:8px;margin-top:6px;border:1px solid #bbb;border-radius:4px}
		.inline{display:inline-block;margin-right:12px}
		.group{margin-top:8px}
		fieldset{border:1px solid #ddd;padding:12px;border-radius:6px}
		.actions{margin-top:14px}
		.note{background:#fffbe6;padding:10px;border:1px solid #ffe58f;margin-bottom:12px}
		.result{background:#f6ffed;border:1px solid #b7eb8f;padding:12px;margin-top:18px}
	</style>
</head>
<body>
	<h1>Registro de Sitios Turísticos de Ecuador</h1>

	<p class="note"><strong>Nota:</strong> El formulario usa <code>method="get"</code> por solicitud. Sin embargo, la carga de archivos (campo <code>file</code>) requiere <code>method="post"</code> y <code>enctype="multipart/form-data"</code> para que el servidor reciba la imagen. Si necesita subir la imagen, cambie el método a POST y añada el enctype.</p>

	<form id="registroForm" method="get" action="">
		<label for="nombre">Nombre del sitio turístico *</label>
		<input type="text" id="nombre" name="nombre" placeholder="Mitad del Mundo, Quilotoa, Baños de Agua Santa" required />

		<label for="descripcion">Descripción del sitio turístico *</label>
		<textarea id="descripcion" name="descripcion" rows="4" placeholder="Breve reseña histórica o características del lugar." required></textarea>

		<label for="provincia">Provincia *</label>
		<select id="provincia" name="provincia" required>
			<option value="">-- Seleccione la provincia --</option>
			<option>Azuay</option>
			<option>Bolívar</option>
			<option>Cañar</option>
			<option>Carchi</option>
			<option>Chimborazo</option>
			<option>Cotopaxi</option>
			<option>El Oro</option>
			<option>Esmeraldas</option>
			<option>Galápagos</option>
			<option>Guayas</option>
			<option>Imbabura</option>
			<option>Loja</option>
			<option>Los Ríos</option>
			<option>Manabí</option>
			<option>Morona Santiago</option>
			<option>Napo</option>
			<option>Orellana</option>
			<option>Pastaza</option>
			<option>Pichincha</option>
			<option>Santa Elena</option>
			<option>Santo Domingo de los Tsáchilas</option>
			<option>Sucumbíos</option>
			<option>Tungurahua</option>
			<option>Zamora Chinchipe</option>
		</select>

		<fieldset>
			<legend>Tipo de turismo *</legend>
			<div class="group">
				<label class="inline"><input type="radio" name="tipo" value="Natural" required> Natural</label>
				<label class="inline"><input type="radio" name="tipo" value="Cultural"> Cultural</label>
				<label class="inline"><input type="radio" name="tipo" value="Aventura"> Aventura</label>
				<label class="inline"><input type="radio" name="tipo" value="Gastronómico"> Gastronómico</label>
			</div>
		</fieldset>

		<fieldset>
			<legend>Servicios disponibles * (seleccione al menos 1)</legend>
			<div class="group">
				<label><input type="checkbox" name="servicios[]" value="Guía turística"> Guía turística</label>
				<label><input type="checkbox" name="servicios[]" value="Hospedaje"> Hospedaje</label>
				<label><input type="checkbox" name="servicios[]" value="Alimentación"> Alimentación</label>
				<label><input type="checkbox" name="servicios[]" value="Transporte"> Transporte</label>
			</div>
		</fieldset>

		<label for="imagen">Imagen representativa del sitio turístico *</label>
		<input type="file" id="imagen" name="imagen" accept="image/*" required />

		<label for="contacto">Correo electrónico de contacto *</label>
		<input type="email" id="contacto" name="contacto" placeholder="ejemplo@dominio.com" required />

		<label for="fecha_registro">Fecha de registro *</label>
		<input type="date" id="fecha_registro" name="fecha_registro" required />

		<div class="actions">
			<input type="submit" value="Enviar registro" />
			<input type="reset" value="Limpiar formulario" />
		</div>
	</form>

	<?php if($submitted): ?>
		<div class="result">
			<h2>Datos recibidos (vía GET)</h2>
			<p><strong>Nombre:</strong> <?php echo h($_GET['nombre'] ?? ''); ?></p>
			<p><strong>Descripción:</strong> <?php echo nl2br(h($_GET['descripcion'] ?? '')); ?></p>
			<p><strong>Provincia:</strong> <?php echo h($_GET['provincia'] ?? ''); ?></p>
			<p><strong>Tipo de turismo:</strong> <?php echo h($_GET['tipo'] ?? ''); ?></p>
			<p><strong>Servicios:</strong>
				<?php
					if(!empty($_GET['servicios']) && is_array($_GET['servicios'])){
						echo h(implode(', ', array_map('strval', $_GET['servicios'])));
					} else {
						echo '<em>No seleccionados</em>';
					}
				?>
			</p>
			<p><strong>Contacto (email):</strong> <?php echo h($_GET['contacto'] ?? ''); ?></p>
			<p><strong>Fecha de registro:</strong> <?php echo h($_GET['fecha_registro'] ?? ''); ?></p>
			<p><strong>Imagen:</strong> <em>La carga de archivos no está disponible mediante GET. Cambie a POST para recibir la imagen en el servidor.</em></p>
		</div>
	<?php endif; ?>

	<script>
		// Validación: al menos un checkbox de servicios debe estar seleccionado
		document.getElementById('registroForm').addEventListener('submit', function(e){
			var checkboxes = document.querySelectorAll('input[name="servicios[]"]');
			var any = Array.prototype.slice.call(checkboxes).some(function(cb){ return cb.checked; });
			if(!any){
				e.preventDefault();
				alert('Por favor seleccione al menos un servicio disponible.');
				return false;
			}

			// Aviso al usuario sobre la limitación del file con GET
			var imagen = document.getElementById('imagen');
			if(imagen && imagen.files && imagen.files.length > 0){
				// No se impide el submit, solo se informa
				var ok = confirm('Ha seleccionado una imagen, recuerde que con method="get" la imagen no será enviada al servidor. ¿Desea continuar?');
				if(!ok){ e.preventDefault(); return false; }
			}
		});
	</script>
</body>
</html>

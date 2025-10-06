<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Examen de Opción Múltiple</title>
<style>
body, html {
  margin: 0;
  padding: 0;
  height: 100%;
  background: #0d1117;
  font-family: Arial, sans-serif;
  color: #00ffff;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 20px;
}

/* ---------- FORMULARIO ---------- */
form {
  width: 100%;
  max-width: 1200px;
  background: rgba(13,17,23,0.95);
  border: 2px solid #00ffff;
  border-radius: 12px;
  padding: 30px;
  display: flex;
  flex-wrap: wrap;          /* permite varias columnas */
  gap: 20px;
  box-sizing: border-box;
}

/* ---------- CADA BLOQUE DE PREGUNTA ---------- */
.question {
  flex: 1 1 45%;            /* dos columnas en pantallas grandes */
  min-width: 300px;         /* se ajusta en pantallas pequeñas */
  background: rgba(0,255,255,0.05);
  padding: 15px;
  border-radius: 8px;
  box-sizing: border-box;
}

h2 {
  margin-top: 0;
  font-size: 18px;
  color: #00ffff;
}

label {
  display: block;
  cursor: pointer;
  margin: 5px 0;
}

input[type="checkbox"] {
  margin-right: 8px;
}

/* ---------- BOTÓN ENVIAR ---------- */
input[type="submit"] {
  background: #00ffff;
  color: #0d1117;
  border: none;
  padding: 12px 22px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: 0.3s;
  margin: 0 auto;
  display: block;
}

input[type="submit"]:hover {
  background: #0d1117;
  color: #00ffff;
  border: 2px solid #00ffff;
}

/* ---------- RESPUESTA DEL SERVIDOR ---------- */
.correct { color: #00ff66; font-weight: bold; }
.incorrect { color: #ff3366; font-weight: bold; }

/* ---------- RESPONSIVE ---------- */
@media (max-width: 768px) {
  .question {
    flex: 1 1 100%;         /* una columna en pantallas pequeñas */
  }
}
</style>
</head>
<body>

<form method="post" action="">
  <div class="question">
    <h2>1. ¿Qué son los hipervínculos?</h2>
    <label><input type="checkbox" name="1[]" value="Son enlaces que permiten conectar un documento web con otro recurso"> Son enlaces que permiten conectar un documento web con otro recurso</label>
    <label><input type="checkbox" name="1[]" value="Son enlaces que permiten abrir un documento sin conexión"> Son enlaces que permiten abrir un documento sin conexión</label>
    <label><input type="checkbox" name="1[]" value="Son enlaces que solo funcionan dentro del mismo sitio web"> Son enlaces que solo funcionan dentro del mismo sitio web</label>
  </div>

  <div class="question">
    <h2>2. ¿Qué es un nombre de dominio?</h2>
    <label><input type="checkbox" name="2[]" value="Una dirección única que identifica un servidor de correo electrónico"> Una dirección única que identifica un servidor de correo electrónico</label>
    <label><input type="checkbox" name="2[]" value="Una dirección única que identifica un sitio web local en una red interna"> Una dirección única que identifica un sitio web local en una red interna</label>
    <label><input type="checkbox" name="2[]" value="Una dirección única que identifica un sitio web en Internet"> Una dirección única que identifica un sitio web en Internet</label>
  </div>

  <div class="question">
    <h2>3. ¿Qué es el desarrollo del lado del cliente?</h2>
    <label><input type="checkbox" name="3[]" value="Es la parte de un sitio web que procesa datos y responde al usuario"> Es la parte de un sitio web que procesa datos y responde al usuario</label>
    <label><input type="checkbox" name="3[]" value="Es la parte de un sitio web que el usuario puede ver e interactuar"> Es la parte de un sitio web que el usuario puede ver e interactuar</label>
    <label><input type="checkbox" name="3[]" value="Es la parte de un sitio web que genera reportes y estadísticas"> Es la parte de un sitio web que genera reportes y estadísticas</label>
  </div>

  <div class="question">
    <h2>4. ¿Qué es el desarrollo del lado del servidor?</h2>
    <label><input type="checkbox" name="4[]" value="Se encarga de recibir datos del usuario y almacenarlos en la base de datos"> Se encarga de recibir datos del usuario y almacenarlos en la base de datos</label>
    <label><input type="checkbox" name="4[]" value="Se encarga de mostrar los datos procesados al usuario en la página web"> Se encarga de mostrar los datos procesados al usuario en la página web</label>
    <label><input type="checkbox" name="4[]" value="Se encarga de procesar la información y gestionar los datos"> Se encarga de procesar la información y gestionar los datos</label>
  </div>

  <input type="submit" value="Enviar">
</form>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $respuestas_correctas = [
        "1" => ["Son enlaces que permiten conectar un documento web con otro recurso"],
        "2" => ["Una dirección única que identifica un sitio web en Internet"],
        "3" => ["Es la parte de un sitio web que el usuario puede ver e interactuar"],
        "4" => ["Se encarga de procesar la información y gestionar los datos"],
    ];

    echo "<div style='width:100%; max-width:800px; margin:20px auto; text-align:center;'>";

    foreach($respuestas_correctas as $pregunta=>$correctas){
        $usuario = isset($_POST[$pregunta]) ? $_POST[$pregunta] : [];
        sort($usuario); sort($correctas);
        if($usuario == $correctas){
            echo "<p>{$pregunta}: <span class='correct'>Correcto ✅</span></p>";
        } else {
            $tu_respuesta = implode(', ', $usuario);
            $correcta_texto = implode(', ', $correctas);
            echo "<p>{$pregunta}: <span class='incorrect'>Incorrecto ❌</span><br>
                  Tu respuesta: {$tu_respuesta}<br>
                  Respuesta correcta: {$correcta_texto}</p>";
        }
    }

    echo "</div>";
}
?>
</body>
</html>

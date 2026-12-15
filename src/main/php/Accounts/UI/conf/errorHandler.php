<?php
/**
 * TODO trabajar en el manejo de errores genéricos.
 * 
 * P,ej: mostrar una página linda y registrar el error: log + email.
 * 
 */

function shutdown() {
 $error = error_get_last();

 //error_get_last() también devuelve avisos (deprecated, warning, notice):
 //sólo nos interesan los errores que cortaron la ejecución.
 $fatales = array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR);

 if ($error !== null && in_array($error['type'], $fatales, true)) {
   //el detalle (mensaje, archivo y línea) ya lo registra PHP en el log del servidor.
   if( !headers_sent() )
     http_response_code(500);
   echo "<p>Ocurrió un error inesperado. Por favor, intente nuevamente.</p>";
  }
}

register_shutdown_function('shutdown');


?>

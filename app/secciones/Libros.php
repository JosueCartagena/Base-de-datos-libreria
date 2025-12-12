<?php
//INSERT INTO cursos (id, nombre_curso) VALUES (NULL, 'Sitio web con PHP');
include_once '../configuraciones/bd.php';
$conexionBD=BD::crearInstancia();

$id=isset($_POST['id'])?$_POST['id']:'';
$nombre_libro=isset($_POST['nombre_libro'])? trim($_POST['nombre_libro']) :'';
$Año_libro=isset($_POST['Año_libro'])? trim($_POST['Año_libro']) :'';
$Editorial_libro = isset($_POST['Editorial_libro']) ? trim($_POST['Editorial_libro']) : '';
$accion=isset($_POST['accion'])?$_POST['accion']:'';



if($accion != ''){
    switch($accion){
        case 'agregar':
            if (!empty($nombre_libro) && !empty($Editorial_libro)) {
                // Verificar si la editorial existe
                $consultaEditorial = $conexionBD->prepare("SELECT EditorialID FROM editoriales WHERE Nombre = :Editorial_libro");
                $consultaEditorial->bindParam(':Editorial_libro', $Editorial_libro);
                $consultaEditorial->execute();
                $editorial = $consultaEditorial->fetch(PDO::FETCH_ASSOC);
                
                if ($editorial) {
                    $editorialID = $editorial['EditorialID'];
                } else {
                    // Insertar nueva editorial
                    $sqlInsertEditorial = "INSERT INTO editoriales (Nombre) VALUES (:Editorial_libro)";
                    $consultaInsert = $conexionBD->prepare($sqlInsertEditorial);
                    $consultaInsert->bindParam(':Editorial_libro', $Editorial_libro);
                    $consultaInsert->execute();
                    $editorialID = $conexionBD->lastInsertId();
                }

                $anio = !empty($Año_libro) ? intval($Año_libro) : null;

                $sql = "INSERT INTO libros (LibroID, Titulo, AnioPublicacion, EditorialID) VALUES (NULL, :nombre_libro, :anio, :editorialID)";
                $consulta = $conexionBD->prepare($sql);
                $consulta->bindParam(':nombre_libro', $nombre_libro);
                $consulta->bindParam(':anio', $anio);
                $consulta->bindParam(':editorialID', $editorialID);
                $consulta->execute();
            }
            break;
        case 'eliminar':
            $sql = "DELETE FROM libros WHERE LibroID = :id";
            $consulta = $conexionBD->prepare($sql);
            $consulta->bindParam(':id', $id);
            $consulta->execute();
            break;
    }
}

$consulta=$conexionBD->prepare("SELECT libros.*, editoriales.Nombre as EditorialNombre FROM libros LEFT JOIN editoriales ON libros.EditorialID = editoriales.EditorialID");
$consulta->execute();
$listalibro=$consulta->fetchAll();

$consultaEditoriales = $conexionBD->prepare("SELECT * FROM editoriales");
$consultaEditoriales->execute();
$listaEditoriales = $consultaEditoriales->fetchAll();
?>
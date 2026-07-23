<?php
require_once "conexionBD.php";

function datosSolicitud()
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $datos = json_decode(file_get_contents('php://input'), true);
        return is_array($datos) ? $datos : [];
    }

    return $_POST;
}

function getAlumno($id = null)
{
    $pdo = ConexionBD::cBD();
    
    if ($id === null) {
        $stmt = $pdo->prepare("SELECT * FROM alumno");
        $stmt->execute();
        return json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } else {
        $stmt = $pdo->prepare("SELECT * FROM alumno WHERE id_Usuario = :id_Usuario");
        $stmt->bindParam(':id_Usuario', $id);
        $stmt->execute();
        return json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    }
}

function postAlumno(){
    $data = datosSolicitud();
    $id_Usuario = $_POST['id_Usuario'];
    $Matricula = $_POST['Matricula'];
    $Carrera = $_POST['Carrera'];
    $Cuatrimestre = $_POST['Cuatrimestre'];

    if ($id_Usuario === '' || $Matricula === '' || $Carrera === '' || $Cuatrimestre === '') {
        return json_encode(["message" => "id_Usuario, Matricula, Carrera y Cuatrimestre son obligatorios"]);
    }

    $pdo = ConexionBD::cBD()->prepare("INSERT INTO alumno (id_Usuario, Matricula, Carrera, Cuatrimestre) 
                                       VALUES (:id_Usuario, :Matricula, :Carrera, :Cuatrimestre)");
    $pdo->bindParam(':id_Usuario', $id_Usuario);
    $pdo->bindParam(':Matricula', $Matricula);
    $pdo->bindParam(':Carrera', $Carrera);
    $pdo->bindParam(':Cuatrimestre', $Cuatrimestre);

    if ($pdo->execute()) {
        return json_encode(["message" => "Alumno creado exitosamente"]);
    } else {
        return json_encode(["message" => "Error al crear el alumno"]);
    }
}
function putAlumno($id){
    $data =json_decode(file_get_contents('php://input'), true);
    $id_Usuario = $id;
    $Matricula = $data['Matricula'];
    $Carrera = $data['Carrera'];
    $Cuatrimestre = $data['Cuatrimestre'];

    if ($Matricula === '' || $Carrera === '' || $Cuatrimestre === '') {
        return json_encode(["message" => "Matricula, Carrera y Cuatrimestre son obligatorios"]);
    }

    $pdo = ConexionBD::cBD()->prepare("UPDATE alumno SET Matricula = :Matricula, Carrera = :Carrera, Cuatrimestre = :Cuatrimestre WHERE id_Usuario = :id_Usuario");
    $pdo->bindParam(':id_Usuario', $id_Usuario);
    $pdo->bindParam(':Matricula', $Matricula);
    $pdo->bindParam(':Carrera', $Carrera);
    $pdo->bindParam(':Cuatrimestre', $Cuatrimestre);

    if ($pdo->execute()) {
        return json_encode(["message" => "Alumno actualizado exitosamente"]);
    } else {
        return json_encode(["message" => "Error al actualizar el alumno"]);
    }
}
function deleteAlumno($id){
    $pdo = ConexionBD::cBD()->prepare("DELETE FROM alumno WHERE id_Usuario = :id_Usuario");
    $pdo->bindParam(':id_Usuario', $id);

    if ($pdo->execute()) {
        return json_encode(["message" => "Alumno eliminado exitosamente"]);
    } else {
        return json_encode(["message" => "Error al eliminar el alumno"]);
    }
}


?>
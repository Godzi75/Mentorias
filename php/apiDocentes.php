<?php

require_once "conexionBD.php";

function getDocente($id = null)
{
    $pdo = ConexionBD::cBD();
    
    if ($id === null) {
        $stmt = $pdo->prepare("SELECT * FROM docente");
        $stmt->execute();
        return json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } else {
        $stmt = $pdo->prepare("SELECT * FROM docente WHERE id_Usuario = :id_Usuario");
        $stmt->bindParam(':id_Usuario', $id);
        $stmt->execute();
        return json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    }
}

function postDocente(){
    $data = datosSolicitud();
    $id_Usuario = $_POST['id_Usuario'];
    $Especialidad = $_POST['Especialidad'];
    $Descripcion = $_POST['Descripcion'];
    $Disponibilidad = $_POST['Disponibilidad'];


    if ($id_Usuario === '' || $Especialidad === '') {
        return json_encode(["message" => "id_Usuario y Especialidad son obligatorios"]);
    }

    $pdo = ConexionBD::cBD()->prepare("INSERT INTO docente (id_Usuario, Especialidad) 
                                       VALUES (:id_Usuario, :Especialidad)");
    $pdo->bindParam(':id_Usuario', $id_Usuario);
    $pdo->bindParam(':Especialidad', $Especialidad);
    $pdo->bindParam(':Descripcion', $Descripcion);
    $pdo->bindParam(':Disponibilidad', $Disponibilidad);

    if ($pdo->execute()) {
        return json_encode(["message" => "Docente creado exitosamente"]);
    } else {
        return json_encode(["message" => "Error al crear el docente"]);
    }
}

function putDocente($id){
    $data =json_decode(file_get_contents('php://input'), true);
    $id_Usuario = $id;
    $Especialidad = $data['Especialidad'];
    $Descripcion = $data['Descripcion'];
    $Disponibilidad = $data['Disponibilidad'];

    if ($Especialidad === '') {
        return json_encode(["message" => "Especialidad es obligatoria"]);
    }

    $pdo = ConexionBD::cBD()->prepare("UPDATE docente SET Especialidad = :Especialidad, Descripcion = :Descripcion, Disponibilidad = :Disponibilidad WHERE id_Usuario = :id_Usuario");
    $pdo->bindParam(':id_Usuario', $id_Usuario);
    $pdo->bindParam(':Especialidad', $Especialidad);
    $pdo->bindParam(':Descripcion', $Descripcion);
    $pdo->bindParam(':Disponibilidad', $Disponibilidad);

    if ($pdo->execute()) {
        return json_encode(["message" => "Docente actualizado exitosamente"]);
    } else {
        return json_encode(["message" => "Error al actualizar el docente"]);
    }
}
function deleteDocente($id){
    $pdo = ConexionBD::cBD()->prepare("DELETE FROM docente WHERE id_Usuario = :id_Usuario");
    $pdo->bindParam(':id_Usuario', $id);

    if ($pdo->execute()) {
        return json_encode(["message" => "Docente eliminado exitosamente"]);
    } else {
        return json_encode(["message" => "Error al eliminar el docente"]);
    }
}

?>
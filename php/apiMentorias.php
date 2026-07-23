<?php 

require_once "conexionBD.php";

function getMentoria(){
    $pdo = ConexionBD::cBD()->prepare(" SELECT p.id_Solicitud, p.id_Alumno, p.id_Docente, p.Motivo, p.Estado, p.fecha_solicitud, ua.Nombre AS AlumnoNombre, ud.Nombre AS DocenteNombre
    FROM solicitud_mentoria p INNER JOIN alumno a  ON p.id_Alumno = a.id_Usuario INNER JOIN usuario ua ON a.id_Usuario = ua.id_Usuario
    INNER JOIN docente d ON p.id_Docente = d.id_Usuario INNER JOIN usuario ud ON d.id_Usuario = ud.id_Usuario
    ");

    if ($pdo->execute()) {
        $mentoria = $pdo->fetchAll(PDO::FETCH_ASSOC);
        return json_encode($mentoria);
    } else {
        $mentoria = json_encode(["message" => "Error al obtener las solicitudes de mentoría"]);
       
    }
     return $mentoria;
}

function postMentoria(){
   
    $id_Alumno = $_POST['id_Alumno'];
    $id_Docente = $_POST['id_Docente'];
    $Motivo = $_POST['Motivo'];
    $Estado = $_POST['Estado'];
    $fecha_solicitud = $_POST['fecha_solicitud'];

    $pdo = ConexionBD::cBD()->prepare("INSERT INTO solicitud_mentoria (id_Solicitud, id_Alumno, id_Docente, Motivo, Estado, fecha_solicitud) 
                                           VALUES (:id_Solicitud, :id_Alumno, :id_Docente, :Motivo, :Estado, :fecha_solicitud)");
   
        $pdo->bindParam(':id_Alumno', $id_Alumno);
        $pdo->bindParam(':id_Docente', $id_Docente);
        $pdo->bindParam(':Motivo', $Motivo);
        $pdo->bindParam(':Estado', $Estado);
        $pdo->bindParam(':fecha_solicitud', $fecha_solicitud);

        if ($pdo->execute()) {
            return json_encode(["message" => "Solicitud creada exitosamente"]);
        } else {
            return json_encode(["message" => "Error al crear la solicitud"]);
        }

}
function putMentoria($id){
    $data =json_decode(file_get_contents('php://input'), true);
    $id_Solicitud = $id;
    $id_Alumno = $data['id_Alumno'];
    $id_Docente = $data['id_Docente'];
    $Motivo = $data['Motivo'];
    $Estado = $data['Estado'];

    if ($Motivo === '' || $Estado === '') {
        return json_encode(["message" => "Motivo y Estado son obligatorios"]);
    }

    $pdo = ConexionBD::cBD()->prepare("UPDATE solicitud_mentoria SET Motivo = :Motivo, Estado = :Estado WHERE id_Solicitud = :id_Solicitud");
    $pdo->bindParam(':id_Solicitud', $id_Solicitud);
    $pdo->bindParam(':id_Alumno', $id_Alumno);
    $pdo->bindParam(':id_Docente', $id_Docente);
    $pdo->bindParam(':Motivo', $Motivo);
    $pdo->bindParam(':Estado', $Estado);
    $pdo->bindParam(':id_Solicitud', $id);

    if ($pdo->execute()) {
        return json_encode(["message" => "Solicitud actualizada exitosamente"]);
    } else {
        return json_encode(["message" => "Error al actualizar la solicitud"]);
    }
}
function deleteMentoria($id){
    $pdo = ConexionBD::cBD()->prepare("DELETE FROM solicitud_mentoria WHERE id_Solicitud = :id_Solicitud");
    $pdo->bindParam(':id_Solicitud', $id);

    if ($pdo->execute()) {
        return json_encode(["message" => "Solicitud eliminada exitosamente"]);
    } else {
        return json_encode(["message" => "Error al eliminar la solicitud"]);
    }
}

?>
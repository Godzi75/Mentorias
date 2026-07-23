<?php 

require_once "conexionBD.php";

function getCita($id = null)
{
    $pdo = ConexionBD::cBD();
    
    if ($id === null) {
        $stmt = $pdo->prepare("SELECT * FROM citas");
        $stmt->execute();
        return json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } else {
        $stmt = $pdo->prepare("SELECT * FROM cita WHERE id_Cita = :id_Cita");
        $stmt->bindParam(':id_Cita', $id);
        $stmt->execute();
        return json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    }
}

function deleteCita($id)
{
    $pdo = ConexionBD::cBD()->prepare("DELETE FROM cita WHERE id_Cita = :id_Cita");
    $pdo->bindParam(':id_Cita', $id);

    if ($pdo->execute()) {
        return json_encode(["message" => "Cita eliminada exitosamente"]);
    } else {
        return json_encode(["message" => "Error al eliminar la cita"]);
    }
}

?>
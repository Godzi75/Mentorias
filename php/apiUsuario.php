<?php
require_once "conexionBD.php";


    function getUsuario($id = null)
    {
        $pdo = ConexionBD::cBD();
        
        if ($id === null) {
            $stmt = $pdo->prepare("SELECT * FROM usuario");
            $stmt->execute();
            return json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        } else {
            $stmt = $pdo->prepare("SELECT * FROM usuario WHERE id_Usuario = :id_Usuario");
            $stmt->bindParam(':id_Usuario', $id);
            $stmt->execute();
            return json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        }
    }
    




function postUsuario(){
    $data = datosSolicitud();
    $nombre = trim($data['Nombre'] ?? '');
    $correo = trim($data['Correo'] ?? '');
    $contrasena = $data['Contrasena'] ?? '';
    $rol = trim($data['Rol'] ?? '');

    if ($nombre === '' || $correo === '' || $contrasena === '' || $rol === '') {
        return json_encode(["message" => "Nombre, correo, contrasena y rol son obligatorios"]);
    }


    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $verificar = ConexionBD::cBD()->prepare("SELECT COUNT(*) FROM usuario WHERE Correo = :correo");
    $verificar->bindParam(':correo', $correo);
    $verificar->execute();
    $existe = $verificar->fetchColumn();

    if($existe > 0){
        $message = json_encode(["message" => "El correo ya está registrado"]);
    } else {
        $pdo = ConexionBD::cBD()->prepare("INSERT INTO usuario (Nombre,Rol, Correo,Contrasena) 
                                           VALUES (:nombre, :rol, :correo, :contrasena)");
        $pdo->bindParam(':nombre', $nombre);
        $pdo->bindParam(':rol', $rol);
        $pdo->bindParam(':correo', $correo);
        $pdo->bindParam(':contrasena', $hash);

        if($pdo->execute()){
            $message = json_encode(["message" => "Usuario registrado"]);
        } else {
            $message = json_encode(["message" => "Error al registrar el usuario"]);
        }
    }

    return $message;
}


function putUsuario($id){
    $data = datosSolicitud();
    
    $id_Usuario = $id;
    $nombre = $data['Nombre'];
    $correo = $data['Correo'];
    $contrasena = $data['Contrasena'];
    $rol = $data['Rol'];
   $contrasena = password_hash($data['Contrasena'], PASSWORD_DEFAULT);
    $pdo = ConexionBD::cBD()-> prepare ("UPDATE  usuario SET Nombre = :nombre, Rol = :rol, Correo = :correo, Contrasena = :contrasena WHERE id_Usuario = :id_Usuario");
    
    $pdo -> bindParam (':id_Usuario',$id_Usuario);
    $pdo -> bindParam (':nombre',$nombre);
    $pdo -> bindParam (':rol', $rol);
    $pdo -> bindParam (':correo',$correo);
    $pdo -> bindParam (':contrasena',$contrasena);
    
    if($pdo -> execute()){
        $message = json_encode(["message" => "Usuario actulizado"]);
    }
    else{
        $message = json_encode(["message" => "Error al actualizar  el usuario"]);
    }
    return $message;


}
function deleteUsuario($id){
    $pdo = ConexionBD::cBD() -> prepare ("DELETE FROM usuario where id_Usuario = :id_Usuario");
    $pdo -> bindParam(':id_Usuario', $id);

    if($pdo -> execute())
    {
    $message =   json_encode(["message" => "Usuario eliminado del registro "]);
    }

    else 
    {
    $message =  json_encode(["message" => "Error al eliminar"]);
    }
return $message;


}
function loginUsuario()
{
    $data = datosSolicitud();
   if(isset($data['correo'])&& isset($data['contrasena'])){
        $correo=$data['correo'];
        $contrasena=$data['contrasena'];
        $pdo = ConexionBD::cBD()-> prepare ("SELECT * from usuario WHERE Correo = :correo");
        $pdo->bindParam(':correo', $correo);
        if($pdo-> execute()){

            $usuario = $pdo -> fetch();
            if(!empty($usuario)){
         if (password_verify($contrasena, $usuario['Contrasena'])) {
                    $_SESSION['id'] = $usuario['id_Usuario'];
                    $_SESSION['Nombre'] = $usuario['Nombre'];
                    $_SESSION['Rol'] = $usuario['Rol'];
                    $message = json_encode(["message" => "Sesion Iniciada"]);
                }else{
                    $message = json_encode(["message" => "Usuario o Contrasena Incorrectos"]);
                }
            }
            else{
                $message = json_encode(["message"=> "El usuario no existe"]);
            }
        }else{
            $message = json_encode(["message"=> "Error en la consulta"]);
        }
   }
   return $message ?? json_encode(["message" => "Correo y contrasena son obligatorios"]);
  
}
?>


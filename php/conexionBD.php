<?php
    class ConexionBD{
        public static function cBD(){
            $bd = new PDO(
                'mysql:host=localhost;dbname=Mentorias;charset=utf8mb4','root','root',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            return $bd;
        }
    }
?>

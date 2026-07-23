<?php
session_start();
header("Content-Type: application/json");
require_once "apiUsuario.php";
require_once "apiMentorias.php";
require_once "apiAlumnos.php";
require_once "apiDocentes.php";
require_once "apiCita.php";

$method = $_SERVER['REQUEST_METHOD'];
$resource = isset($_GET['resource']) ? $_GET['resource'] : null;
$id = isset($_GET['id']) ? $_GET['id'] : null;

switch ($method) {

    case 'GET':
        llamadaGet($resource, $id);
        break;

    case 'POST':
        llamadaPost($resource);
        break;

    case 'PUT':
    case 'PATCH':
        llamadaPut($resource, $id);
        break;

    case 'DELETE':
        llamadaDelete($resource, $id);
        break;

    default:
        echo json_encode(["message" => "Método no soportado"]);
        break;
}

// ====================== GET ======================

function llamadaGet($resource, $id)
{
    switch ($resource) {

        case 'usuario':
            echo getUsuario($id);
            break;
        case 'mentoria':
            echo getMentoria($id);
            break;
        case 'alumno':
            echo getAlumno($id);
            break;
        case 'docente':
            echo getDocente($id);
            break;
        case 'cita':
            echo getCita($id);
            break;

        default:
            echo json_encode(["message" => "Recurso no encontrado"]);
            break;
    }
}

// ====================== POST ======================

function llamadaPost($resource)
{
    switch ($resource) {

        case 'usuario':
            echo postUsuario();
            break;
        case 'mentoria':
            echo postMentoria();
            break;
        
        case 'alumno':
            echo postAlumno();
            break;

        case 'docente':
            echo postDocente();
            break;

        case 'login':
            echo loginUsuario();
            break;

        default:
            echo json_encode(["message" => "Recurso no encontrado"]);
            break;
    }
}

// ====================== PUT ======================

function llamadaPut($resource, $id)
{
    switch ($resource) {

        case 'usuario':
            echo putUsuario($id);
            break;

            case 'mentoria':
            echo putMentoria($id);
            break;

            case 'alumno':
            echo putAlumno($id);
            break;

            case 'docente':
            echo putDocente($id);
            break;

        default:
            echo json_encode(["message" => "Recurso no encontrado"]);
            break;
    }
}

// ====================== DELETE ======================

function llamadaDelete($resource, $id)
{
    switch ($resource) {

        case 'usuario':
            echo deleteUsuario($id);
            break;

        case 'mentoria':
            echo deleteMentoria($id);
            break;
        
        case 'alumno':
            echo deleteAlumno($id);
            break;
        
        case 'docente':
            echo deleteDocente($id);
            break;
        case 'cita':
            echo deleteCita($id);
            break;

        default:
            echo json_encode(["message" => "Recurso no encontrado"]);
            break;
    }
}
?>
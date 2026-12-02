<?php
session_start();
const DB_HOST='127.0.0.1'; const DB_NAME='biblioteca_atenea'; const DB_USER='root'; const DB_PASS='';
try {$db=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);} catch(PDOException $e){http_response_code(503);exit('Importa database.sql en phpMyAdmin y verifica config.php.');}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function q($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function me(){return $_SESSION['user']??null;} function admin(){return (me()['rol']??'')==='admin';}
function need($a=false){if(!me()||($a&&!admin()))throw new RuntimeException('Acceso no autorizado.');}
function token(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function csrf(){if(!hash_equals(token(),$_POST['csrf']??''))throw new RuntimeException('Solicitud inválida.');}
function field(){echo '<input type="hidden" name="csrf" value="'.e(token()).'">';}
function upload($key,$types,$max){$f=$_FILES[$key]??null;if(!$f||$f['error']===UPLOAD_ERR_NO_FILE)return null;if($f['error']!==UPLOAD_ERR_OK||$f['size']>$max)throw new RuntimeException('Archivo demasiado grande o inválido.');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);if(!isset($types[$mime]))throw new RuntimeException('Formato de archivo no permitido.');$name=bin2hex(random_bytes(18)).'.'.$types[$mime];if(!move_uploaded_file($f['tmp_name'],__DIR__.'/uploads/'.$name))throw new RuntimeException('No se pudo guardar el archivo.');return $name;}

<?php 

require_once "../../classes/conexao.php";
require_once "../../classes/usuarios.php";


$obj = new usuarios();

$senha = sha1($_POST['senha']);

$dados=array(
	$nome= $_POST['nome'],
	$usuario= $_POST['usuario'],
	$email= $_POST['email'],
	$senha= $_POST['senha']

);

echo $obj->registroUsuario($dados);

 ?>
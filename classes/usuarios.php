<?php 

class usuarios{
	public function registroUsuario($dados){
		$c = new conexao();
		$conexao=$c->conexao();

		$data = date('Y-m-d');

		$sql = "INSERT INTO usuarios (email, senha, nome, user, dataCaptura) VALUES ('$dados[0]', '$dados[1]', '$dados[2]', '$dados[3]', '$data')";

		return mysqli_query($conexao, $sql);
	}



	public function login($dados){
			$c = new conexao();
		$conexao=$c->conexao();

		$senha = sha1($dados[1]);

		$_SESSION['usuario'] = $dados[0];
		$_SESSION['iduser'] = self::trazerId($dados);

		$sql = "SELECT * from usuarios where email = '$dados[0]' and senha = '$dados[1]' ";

		$result = mysqli_query($conexao, $sql);

		echo $sql;

		if(mysqli_num_rows($result) > 0){
			return 1;
		}else{
			return 0;
		}


	}


	public function trazerId($dados){
		$c = new conexao();
		$conexao=$c->conexao();

		$senha = sha1($dados[1]);

		$sql = "SELECT id from usuarios where email='$dados[0]' and senha = '$dados[1]' ";
		$result = mysqli_query($conexao, $sql);
		return mysqli_fetch_row($result)[0];
	}
}

 ?>
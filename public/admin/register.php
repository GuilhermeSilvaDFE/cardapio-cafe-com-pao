<?php
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/utils/session.php';
startAppSession();

if ((int) $pdo->query('SELECT COUNT(*) FROM usuario')->fetchColumn() > 0) {
	header('Location: login.php');
	exit();
}

$modal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nome = trim($_POST['usuario'] ?? '');
	$senha = $_POST['numeros'] ?? '';
	$consulta = $pdo->prepare('SELECT 1 FROM usuario WHERE nome = :nome');
	$consulta->execute(['nome' => $nome]);

	if ($consulta->fetchColumn()) {
		$modal = true;
	} else {
		$insert = $pdo->prepare('INSERT INTO usuario (nome, senha) VALUES (:nome, :senha)');
		$insert->execute([
			'nome' => $nome,
			'senha' => password_hash($senha, PASSWORD_DEFAULT),
		]);
		header('Location: login.php');
		exit();
	}
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="styles/cdt.css">
	<link rel="shortcut icon" href="assets/favicon.png" type="image/png">
</head>
<body>
	<?php
		if ($modal) {
			echo	'<dialog id="modal" open>';
			echo		'<aside id="fundo">';
			echo		'</aside>';
			echo		'<div id="warn">';
			echo			'<p>Esse nome já existe.</p>';
			echo			'<form id="modal-form" method="dialog">';
			echo				'<button id="modal-bt">Fechar</button>';
			echo			'</form>';
			echo		'</div>';
			echo	'</dialog>';
		}
	?>
	<aside id="background">
    </aside>
	
	<aside id="luz">
		<div id="logo">
			<img src="assets/Logo.png" alt="logo">
		</div>
	</aside>

    <main id="esq">
	
        <header id="header">
            <div id="title">
                <p>Cadastro</p>
            </div>
            <div id="exp">
                <p>Essa etapa é necesária uma única vez, a menos que você deseje redefinir sua senha e nome de perfil.</p>
            </div>
        </header>

        <form method="POST" action="">

			<div class="campo">
				<div class="iconizinho">
					<img src="assets/profile.png" alt="logo">
				</div>
				<label for="nm">Crie um nome de perfíl:</label>   
				<input type="text" id="nm" name="usuario" placeholder="Nome" maxlength="40" required/>
			</div>
			
			<div class="campo">
				<div class="iconizinho">
					<img id="clicker" src="assets/lock.png" alt="fechado">
				</div>
				<label for="sh">Crie uma senha:</label>
				<input type="password" id="sh" name="numeros" placeholder="Senha" maxlength="20" minlength="5" required/>
            </div>
			
            <div id="botao">
                <button>Confirmar</button>
				<a href="login.php" target="_self">Fazer Login</a>
            </div>
            
        </form>
    </main>
	
	<aside id="bck2">
    </aside>

	<script src="scripts/script.js"></script>
</body>
</html>
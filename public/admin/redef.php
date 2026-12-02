<?php
require __DIR__ . '/../../src/connection.php';

$modal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$olduser = trim($_POST['olduser'] ?? '');
	$oldpass = $_POST['oldpass'] ?? '';
	$newuser = trim($_POST['newuser'] ?? '');
	$newpass = $_POST['newpass'] ?? '';
	$consulta = $pdo->prepare('SELECT id, nome, senha FROM usuario WHERE nome = :nome');
	$consulta->execute(['nome' => $olduser]);
	$usuario = $consulta->fetch();

	if ($usuario && password_verify($oldpass, $usuario['senha'])) {
		$atualizacao = $pdo->prepare('UPDATE usuario SET nome = :nome, senha = :senha WHERE id = :id');
		$atualizacao->execute([
			'nome' => $newuser,
			'senha' => password_hash($newpass, PASSWORD_DEFAULT),
			'id' => $usuario['id'],
		]);
		header('Location: login.php');
		exit();
	}

	$modal = true;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir cadastro</title>
    <link rel="stylesheet" href="styles/redef.css">
	<link rel="shortcut icon" href="assets/favicon.png" type="image/png">
</head>
<body>
	<?php
		if ($modal) {
			echo	'<dialog id="modal" open>';
			echo		'<aside id="fundo">';
			echo		'</aside>';
			echo		'<div id="warn">';
			echo			'<p>Nome e/ou Senha incorretos.</p>';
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
                <p>Redefinir Cadastro</p>
            </div>
            <div id="exp">
                <p>Para redefinir seu cadastro, insira seu nome e senha do cadastro atual. Após isso, siga com as novas credênciais.</p>
            </div>
        </header>

        <form action="" method="POST">

            <div class="linha">

                <div class="campo">
					<img class="img" src="assets/profile.png" alt="logo">
                    <label for="nm">Nome de perfíl atual:</label>
                    <input type="text" id="nm" name="olduser" placeholder="Nome" required/>
                </div>


                <div class="campo">
					<img id="clicker" class="img" src="assets/lock.png" alt="fechado">
                    <label for="sh">Senha atual:</label>
                    <input type="password" id="sh" name="oldpass" placeholder="Senha" required/> 
                </div>
            </div>

            <div class="linha">
                
                <div class="campo">
					<img class="img" src="assets/profile.png" alt="logo">
                    <label for="nm2">Novo nome de perfíl:</label>
                    <input type="text" id="nm2" name="newuser" placeholder="Nome" maxlength="40"required/>
                </div>


                <div class="campo">
					<img id="clicker2" class="img" src="assets/lock.png" alt="fechado">
                    <label for="sh2">Nova senha:</label>
                    <input type="password" id="sh2" name="newpass" placeholder="Senha" maxlength="20" minlength="5" required/>
                </div>
            </div>

			<div id="botao">
				<a href="login.php" target="_self">Voltar</a>
                <button>Confirmar</button>
            </div>
			
        </form>
    </main>
	
	<aside id="bck2">
    </aside>
      
	<script src="scripts/script.js"></script>
	<script src="scripts/script2.js"></script>
</body>
</html>
<?php
require __DIR__ . '/../../src/connection.php';
require __DIR__ . '/../../src/utils/session.php';
startAppSession();

$modal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$user = trim($_POST['user'] ?? '');
	$pass = $_POST['pass'] ?? '';
	$stmt = $pdo->prepare('SELECT id, nome, senha FROM usuario WHERE nome = :user');
	$stmt->execute(['user' => $user]);
	$admin = $stmt->fetch();

	if ($admin && password_verify($pass, $admin['senha'])) {
		session_regenerate_id(true);
		$_SESSION['admin_user_id'] = $admin['id'];
		$_SESSION['admin_user_name'] = $admin['nome'];
		header('Location: index.php');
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
    <title>Login</title>
    <link rel="stylesheet" href="styles/login.css">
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
                <p>Login</p>
            </div>
        </header>

        <form action="" method="POST">
          
			<div class="campo">
				<div class="iconizinho">
					<img src="assets/profile.png" alt="logo">
				</div>
				<input type="text" id="nm" name="user" placeholder="Nome" required/>
			</div>
			
			<div class="campo">
				<div class="iconizinho">
					<img id="clicker" src="assets/lock.png" alt="fechado">
				</div>
				<input type="password" id="sh" name="pass" placeholder="Senha" required/>
			</div>

            <div id="botao">
                <button>Confirmar</button>
				<a href="redef.php" target="_self">Redefinir Cadastro</a>
				<a href="register.php" target="_self">Criar primeiro acesso</a>
            </div>

        </form>
    </main>

    <aside id="bck2">
    </aside>

	<script src="scripts/script.js"></script>
</body>
</html>
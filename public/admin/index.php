<?php
require __DIR__ . '/../../src/utils/session.php';
startAppSession();

if (!isAdminAuthenticated()) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/variables.css">
    <link rel="stylesheet" href="./styles/modifiers.css">
    <link rel="stylesheet" href="./styles/components/message.css">
    <link rel="stylesheet" href="./styles/components/buttons.css">
    <link rel="stylesheet" href="./styles/components/tables.css">
    <link rel="stylesheet" href="./styles/app.css">
    <title>Editor | Cardápio</title>

   
</head>
<body>
    <header class="header">
        <div class="wrapper-navbar">
            <search class="navbar">
                <div class="wrapper-logo">
                    <img src="./assets/Logo2.png" alt="logo padaria cáfe com pão">
                    <h1 class="title">Gerenciamento do Cardápio</h1>
                </div>

                
                <div class="wrapper-links">
                    <a href="../" class="links">Cardápio</a>
                    <a href="redef.php" class="links">Redefinir acesso</a>
                    <a href="logout.php" class="links">Sair</a>
                </div>
         </search>
        </div>
       
    </header>
    <main class="main">
        <hr class="line">
       
        <button id="btn-add-section">➕ Criar uma nova seção</button>
    </main>
    <script type="module" src="./scripts/app.js"></script>
</body>
</html>
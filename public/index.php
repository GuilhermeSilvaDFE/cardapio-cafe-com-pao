
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="shortcut icon" href="./img/favicon.png" type="image/png">
    <title>cardápio café com pão</title>
</head>
<body>
    <header class="header">
        <div class="conteiner-logo">
             <img class="logo" src="./img/Logo.png" alt="logo padaria cafe com pao">
        </div>
        
        <search class="search">
            <a href="./admin/login.php" class="search__item">Área administrativa</a>
        </search>
    </header>
    <main class="main">
       

        <?php
            require __DIR__ . '/../src/connection.php';

            function listItemsOfTableInHTML ($identifier){
                global $pdo;

                $produtos = "";
                $query = "SELECT * FROM $identifier";
                $tabela = $pdo
                        ->query($query)
                        ->fetchAll();

                foreach ($tabela as $rows){
                    [
                        "observacao" => $description,
                        "nome_pedido" => $name,
                        "preco" => $price
                    ] = $rows;

                    $name = htmlspecialchars((string) $name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $description = htmlspecialchars((string) $description, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $price = number_format((float) $price, 2, ',', '.');

                    $produtos .=
                    "<p class='produtos'>
                        <span class='nome'>
                            $name
                            <span class='descricao'>$description</span>
                        </span>
                        <span class='valor'>R$ $price</span>
                    </p>";
                }

                return $produtos;

            }

            $query = "SELECT * FROM categorias";
            $categorias = $pdo
                ->query($query)
                ->fetchAll();


            foreach ($categorias as $categoria){
                static $count = 0;
                $count++;

                ["identificador" => $identifier, "nome" => $nome] = $categoria;
                if (!preg_match('/\Atbl_[a-f0-9]{16}\z/', $identifier)) {
                    continue;
                }

                $nome = strtoupper($nome);
                $nome = htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $produtos = listItemsOfTableInHTML($identifier);
               

                echo "<div class='sections-products'>
                        <h2 id='section_$count' class='title-product'>$nome</h2>
                        
                        $produtos

                      </div>";
            }    
        ?>


      
    </main>

    <footer class="footer">

        <!-- Bloco 1: Instagram -->
        <div class="info-card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                </svg>
            </div>
            <div class="card-label">INSTAGRAM</div>
            <a href="https://instagram.com/Cafecompao_slz" target="_blank" class="card-value">@Cafecompao_slz</a>
        </div>

        <!-- Bloco 2: WhatsApp -->
        <div class="info-card">
        <a href="https://wa.me/5598982924609" target="_blank" class="card-value">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
            </div>
            <div class="card-label">WHATSAPP</div>
            <span>(98) 98292-4609</span>
        </a>
        </div>

        <!-- Bloco 3: Endereço -->
        <div class="info-card">
        <div class="card-icon">
            <svg viewBox="0 0 24 24">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
            </svg>
        </div>
        <div class="card-label">ENDEREÇO</div>
        <div class="card-value">Rua Grécia, 15, Anjo Da Guarda</div>
        <div class="card-subvalue">São Luís — MA</div>
        </div>

        <!-- Linha Divisória -->
        <div class="divider"></div>

        <!-- CNPJ -->
        <div class="footer-cnpj">
        CNPJ: 16.598.367.0001.99
        </div>
    </footer>

    <script src="./js/script.js"></script>
    
</body>
</html>

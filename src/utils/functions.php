<?php

function gerarNomeTabela() {
    return "tbl_" . bin2hex(random_bytes(8));
}

function getCategoryById ($id){
    global $categories;

    $category = array_filter(
        $categories, 
        fn($category) => $category["id"] ==  $id
    );

    $category = array_shift($category);

    return $category;
}
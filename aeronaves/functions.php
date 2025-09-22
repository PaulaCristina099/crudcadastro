<?php

    include('../config.php');
    include(DBAPI);

    $customers = null;
    $customer = null;

    /**
     *  Listagem de Clientes
     */
    function index() {
        global $aeronaves;
        $aeronaves = find_all("aeronaves");
    }

    /**
     * Cadastro de Aeronaves
     */
    function add() {

        if (!empty($_POST['aeronave'])) {
            
            $today = 
            date_create('now', new DateTimeZone('America/Sao_Paulo'));

            $aeronave = $_POST['aeronave'];
            $aeronave['modified'] = $aeronave['created'] = $today->format("Y-m-d H:i:s");
            
            save('aeronaves', $aeronave);
            header('location: index.php');
        }
    }

    /**
     *	Atualizacao/Edicao de Aeronave
    */

    function edit() {

        $now = date_create('now', new DateTimeZone('America/Sao_Paulo'));

        if (isset($_GET['id'])) {

            $id = $_GET['id'];

            if (isset($_POST['aeronave'])) {

                $aeronave = $_POST['aeronave'];
                $aeronave['modified'] = $now->format("Y-m-d H:i:s");

                update("aeronaves", $id, $aeronave);
                header("location: index.php");
            } else {

                global $aeronave;
                $aeronave = find("aeronaves", $id);
            } 
        } else {
            header('location: index.php');
        }
    }

   /**
     * Visualização de uma Aeronave
     */
    function view($id = null) {
        global $aeronave;
        $aeronave = find('aeronaves', $id);
    }
    
    //Formata data
    function formataData($data, $formato){
        $novadata = new DateTime($data, new DateTimeZone("America/Sao_Paulo"));
        return $novadata->format($formato);
    }
    // Formata telefones
    function formataTel($tel){
        $telefone = "(" .substr($tel, 0, 2) . ")" . substr($tel, 2, 5) . "-" .substr($tel, 7, 4);
        return $telefone;
    }

    //Formata CEP
    function formataCEP($cep){
        $cepupd = substr($cep, 0, 5) . "-" . substr($cep, 5, 3);
        return $cepupd;
    }

    /**
     * Exclusão de uma Aeronave
     */
    function delete($id = null) {

        global $aeronave;
        $aeronave = remove('aeronaves', $id);

        header('location: index.php');
    }
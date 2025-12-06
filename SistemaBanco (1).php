<?php

    function CriarUsuario(&$usuarios){

        $cpf  = readline("Informe o seu cpf: ");

        if (isset($usuarios[$cpf])) {
            print("Bem-vindo de volta, " . $usuarios[$cpf]['nome'] . "!\n");
            sleep(2);
            return;
        }
        
        $nome = readline("Informe o seu nome: ");

        $usuarios[$cpf] = [
            "nome"   => $nome,
            "cpf"    => $cpf,
            "contas" => []
        ];

        print("Usuário criado com sucesso!\n");
    }

    function CriarBanco(&$usuarios){
        $cpf = readline("Informe o CPF do usuário: ");
        if(!isset($usuarios[$cpf])){
            print("Usuário não encontrado!\n");
            die();
        }
        
        $contas = &$usuarios[$cpf]['contas'];

        $banco = 0;
        $nome = readline("Crie o nome de sua conta: ");

        $ChequeEspecial = readline("Quantos de cheque especial vc quer?");

        while(true){
            $Id = rand(10000, 100000);
            if(!isset($contas[$Id])){
                break;
            }
        }
        $banco = ["nome" => $nome, "saldos" => 0,"ChequeEspecial" => $ChequeEspecial,"Id" => $Id, "Extrato" => [("Conta Criada em " . date("d/m/Y H:i:s"))]];
        $contas[$Id] = $banco;
        print("Conta criada com sucesso!\n");
        print("Seu Id de conta é: " . $Id . "\n");
        sleep(2);
    }

    function OperacoesBancarias(&$usuarios, $operacao){
        Clear();

        $cpf = readline("Informe o CPF do usuário: ");
        if(!isset($usuarios[$cpf])){
            print("Usuário não encontrado!\n");
            die();
        }

        $contas = &$usuarios[$cpf]['contas'];

        $numConta = (int)readline("Informe o Nmr da conta que deseja operar:\n");

        if(!isset($contas[$numConta])){
            print("Conta não encontrada!\n");
            die();
        }

        Clear();
        switch($operacao){
            case 1:
                $valor = (float)readline("Digite o valor a ser depositado: R$ ");
                if ($valor <= 0) {
                    print("Valor inválido para depósito!\n");
                    break;
                }
                $contas[$numConta]['saldos'] += $valor;
                print("Depósito realizado com sucesso! Novo saldo: R$ " . $contas[$numConta]['saldos'] . "\n");
                array_push($contas[$numConta]['Extrato'], "\033[32mDepósito de R$ " . $valor . " em " . date("d/m/Y H:i:s") . "\033[0m");
                break;
            case 2:
                $valor = (float)readline("Digite o valor a ser sacado: R$ ");
                if ($valor <= 0) {
                    print("Valor inválido para saque!\n");
                    break;
                }

                $limiteTotal = $contas[$numConta]['saldos'] + $contas[$numConta]['ChequeEspecial'];

                if ($valor > $limiteTotal) {
                    print("Saque não autorizado! Valor excede o limite (saldo + cheque especial).\n");
                    break;
                }

                $contas[$numConta]['saldos'] -= $valor;
                print("Saque realizado com sucesso! Novo saldo: R$ " . $contas[$numConta]['saldos'] . "\n");
                array_push(
                    $contas[$numConta]['Extrato'],
                    "\033[31mSaque de R$ " . $valor . " em " . date("d/m/Y H:i:s") . "\033[0m"
                );
                    break;
            case 3:
                print("Seu saldo atual é: R$ " . $contas[$numConta]['saldos'] . "\n");
                break;
            default:
                print("Operação inválida!\n");
        }

        readline("Pressione Enter para continuar...");
    }   

    function Extrato($usuarios){
        Clear();

        $cpf = readline("Informe o CPF do usuário: ");
 
        if(!isset($usuarios[$cpf])){
            print("Usuário não encontrado!\n");
            die();
        }

        $contas = &$usuarios[$cpf]['contas'];

        $numConta = readline("Informe o nmr ae para ver o extrato:\n");
        if(!isset($contas[$numConta])){
            print("Conta não encontrada!\n");
            die();
        }
        Clear();
        print("Extrato da conta " . $contas[$numConta]['nome'] . ":\n");
        foreach($contas[$numConta]['Extrato'] as $evento){
            print($evento . "\n");
        }
        readline("Pressione Enter para continuar...");
    }

    function ListarContas(&$usuarios){
        Clear();
        print("Listando todas as contas:\n");
        foreach($usuarios as $cpf => $usuario){
            print("\nUsuário: " . $usuario['nome'] . " (CPF: " . $cpf . ")\n");
            foreach($usuario['contas'] as $conta){
                print("  - Conta: " . $conta['nome'] . " | Saldo: R$ " . $conta['saldos'] . " | ID: " . $conta['Id'] . "\n");
            }
        }
        $numConta = readline("\nEnter para voltar ao menu principal...");
    }

    function Clear(){
        if (strncasecmp(PHP_OS, 'WIN', 3) == 0) {
            system('powershell -Command "clear"');
        } else {
            system('clear');
        }
    }

    function Menu(){
        print("O que deseja fazer?\n1- Criar Uma Conta\n2- Depositar\n3- Sacar\n4- Ver Saldo\n5- Extrato\n6- Criar Usuario\n7- Listar Contas\n8- Sair\n");
        $numConta = readline(false);
        return $numConta;
    }
    $usuarios = [];
    Clear();

    print ("Bem vindo ao sistema bancário!\n");
    CriarUsuario($usuarios);


    while(true){
        Clear();
        $Num = Menu();
        switch($Num){
            case 1:
                CriarBanco($usuarios);
                sleep(2);
                break;
            case 2:
                OperacoesBancarias($usuarios,1);
                break;
            case 3:
                OperacoesBancarias($usuarios,2);
                break;
            case 4:
                OperacoesBancarias($usuarios,3);
                break;
            case 5:
                Extrato($usuarios);
                break;
            case 6:
                CriarUsuario($usuarios);
                break;
            case 7:
                ListarContas($usuarios);
                break;
            case 8:
                Clear();
                print("Obrigado por usar nosso sistema bancário, até mais!\n");
                exit;
            default:
                print "Opção inválida! Tente novamente.\n";
            }
    }
<?php
  //Estruturas de Repetição
  // While
  // $i = -1;
  // while($i >= 0){
  //   echo "$i \n";
  //   $i = $i - 4;
  // }

  // Do ... While
  // $i = -1;
  // do{
  //   echo "$i \n";
  //   $i = $i - 4;
  // }while($i >= 0);

  // Sistema de Login com While
  // $user = readline("Digite o usuário: ");
  // $pass = readline("Digite a senha: ");

  // while($user != "admin" || $pass != "1234"){
  //   echo "Tem alguma coisa errada :-(";
  //   $user = readline("Digite o usuário: ");
  //   $pass = readline("Digite a senha: ");
  // }

  // For
  // for ($i = 100; $i >= 0; $i--){
  //   echo "$i \n";
  // }

  // Estruturas de Dados
  $notas = [];
  $notas = readline("Digite uma nota: ");
  $i = 0;
  while($notas >= 0){
    $notas[$i] = $nota;
    $nota = readline("Digite outra nota: ");
    $i++;
  }
  $soma = 0;
  for($i = 0; $i <= count($notas) - 1; $i++){
    $soma += $notas[$i];
  }
?>
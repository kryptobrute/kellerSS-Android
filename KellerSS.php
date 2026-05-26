#!/usr/bin/php
<?php
function color($text, $code) {
    return "\033[" . $code . "m" . $text . "\033[0m";
}

$ciano = "1;36";
$ciano_escuro = "0;36";
$verde = "1;32";
$branco = "1;37";
$azul_forte = "1;34";
$azul_escuro_medio = "0;34";
$amarelo = "1;33";
$vermelho = "1;31";

function scannerScreen() {
    global $ciano, $ciano_escuro, $verde, $branco, $azul_forte, $azul_escuro_medio, $amarelo, $vermelho;
    
    system('clear');
    
    echo color(" KellerSS Android ", $ciano) . color("Fucking Cheaters", $azul_escuro_medio) . "\n";
    echo color(" discord.gg/allianceoficial", $branco) . "\n";
    
    echo color("
 _  __     _ _           _____ _____
| |/ /__ _| | | ___ _ _|  ___/  ___|
| ' </ _` | | |/ _ \ '__| |__ \__ \\
|_|\_\__,_|_|_|\___/_|   \____/____/
", $ciano_escuro);
    
    echo "\n";
    echo color(" Coded By: KellerSS", "0;36") . "\n\n";
    
    echo color(" [", $branco) . color("b

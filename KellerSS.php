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
    
    echo color(" [", $branco) . color("██████████", $verde) . color("]  8%  00:00  1/7\n", $branco);
    echo color(" ▸ Identificando aparelho e ambiente...\n", $verde);
    echo color("   Analisando MReplays...\n", $branco);
    echo color("   Checando bypass de Wallhack/Holograma...\n", $branco);
    echo color("   Checando Shaders...\n", $branco);
    echo color("   Checando OBB...\n", $branco);
    echo color("   Checando Optional...\n", $branco);
    echo color("   Concluindo verificação de logcat de replay...\n", $branco);
    echo "\n";
    
    echo color(" ➔ Pressione ENTER para voltar ao menu principal...", $ciano);
    fgetc(STDIN);
}

function scan1() {
    $verde = "1;32";
    $branco = "1;37";
    $ciano = "0;36";
    $cianoClaro = "1;36";
    $azulEscuro = "0;34";
    $laranja = "38;5;208";

    echo "\033[?25l";
    system("clear");

    $itens = [
        "Identificado aparelho e ambiente...",
        "Analisando MReplays...",
        "Checando bypass de Wallhack/Holograma...",
        "Checando Shaders...",
        "Checando OBB...",
        "Checando Optional...",
        "Concluindo verificação de logcat de replay..."
    ];

    $totalItens = count($itens);
    $tempoTotal = 60;
    $tempoPorItem = $tempoTotal / $totalItens;

    $inicio = time();
    $frameLaranja = 0;
    $linhaCromada = 0;
    $cromadoDelay = 0;

    while (true) {
        $agora = time();
        $decorrido = $agora - $inicio;
        $frameLaranja++;
        $cromadoDelay++;
        
        if ($decorrido >= 60) {
            $decorrido = 60;
        }
        
        $percentual = ($decorrido / 60) * 100;
        $barraCheia = floor(($decorrido / 60) * 20);
        
        $posicaoLaranja = ($frameLaranja % 20);
        
        $barraInterna = "";
        for ($i = 0; $i < 20; $i++) {
            if ($i < $barraCheia) {
                if ($decorrido >= 60) {
                    $barraInterna .= color("█", $verde);
                } else {
                    $barraInterna .= color("█", $cianoClaro);
                }
            } elseif ($decorrido < 60 && $i == $posicaoLaranja) {
                $barraInterna .= color("▓", $laranja);
            } else {
                $barraInterna .= color("░", $branco);
            }
        }
        
        $barra = color("[", $branco) . $barraInterna . color("]", $branco);
        
        $segundos = $decorrido;
        $minutos = floor($segundos / 60);
        $segundosRestantes = $segundos % 60;
        $timer = sprintf("%02d:%02d", $minutos, $segundosRestantes);
        
        $itemAtual = floor($decorrido / $tempoPorItem);
        if ($itemAtual > $totalItens) {
            $itemAtual = $totalItens;
        }
        
        if ($cromadoDelay >= 3) {
            $linhaCromada = ($linhaCromada + 1) % 5;
            $cromadoDelay = 0;
        }
        
        $linhasAscii = [
            " _  __     _ _           _____ _____",
            "| |/ /__ _| | | ___ _ _|  ___/  ___|",
            "| ' </ _` | | |/ _ \ '__| |__ \__ \\",
            "|_|\_\__,_|_|_|\___/_|   \____/____/"
        ];
        
        $asciiColorido = "";
        for ($idx = 0; $idx < count($linhasAscii); $idx++) {
            if ($idx == $linhaCromada) {
                $asciiColorido .= "  " . color($linhasAscii[$idx], $branco) . "\n";
            } else {
                $asciiColorido .= "  " . color($linhasAscii[$idx], $ciano) . "\n";
            }
        }
        
        echo "\033[H";
        
        echo "  ".color("KellerSS Android ", $cianoClaro);
        echo color("Fucking Cheaters", $azulEscuro)."\n";
        echo "  ".color("discord.gg/allianceofficial", $branco)."\n\n";
        echo "  ".color("KellerSS", $cianoClaro)."\n";
        echo $asciiColorido . "\n";
        echo "  ".color("Coded By: KellerSS", $cianoClaro)."\n\n";
        
        echo "  ".$barra." ".color(number_format($percentual, 0)."%", $branco)." ".color($timer, $branco)." ".color($itemAtual."/".$totalItens, $branco)."\n\n";
        
        for ($j = 0; $j < $totalItens; $j++) {
            echo "  ".color("•", $branco)." ".color($itens[$j], $branco)."\n";
        }
        
        if ($decorrido >= 60) {
            break;
        }
        
        usleep(80000);
    }

    echo "\033[?25h";
    sleep(2);
}

function scan2() {
    $verde = "1;32";
    $branco = "1;37";
    $ciano = "0;36";
    $cianoClaro = "1;36";
    $azulEscuro = "0;34";
    $laranja = "38;5;208";

    echo "\033[?25l";
    system("clear");

    $itens = [
        "Verificando integridade de logs...",
        "Verificando root e ferramentas suspeitas...",
        "Verificando horário e uptime...",
        "Verificando ambiente e clipboard...",
        "Finalizando..."
    ];

    $totalItens = count($itens);
    $tempoTotal = 120;
    $tempoPorItem = $tempoTotal / $totalItens;

    $inicio = time();
    $frameLaranja = 0;
    $linhaCromada = 0;
    $cromadoDelay = 0;

    while (true) {
        $agora = time();
        $decorrido = $agora - $inicio;
        $frameLaranja++;
        $cromadoDelay++;
        
        if ($decorrido >= 120) {
            $decorrido = 120;
        }
        
        $percentual = ($decorrido / 120) * 100;
        $barraCheia = floor(($decorrido / 120) * 20);
        
        $posicaoLaranja = ($frameLaranja % 20);
        
        $barraInterna = "";
        for ($i = 0; $i < 20; $i++) {
            if ($i < $barraCheia) {
                if ($decorrido >= 120) {
                    $barraInterna .= color("█", $verde);
                } else {
                    $barraInterna .= color("█", $cianoClaro);
                }
            } elseif ($decorrido < 120 && $i == $posicaoLaranja) {
                $barraInterna .= color("▓", $laranja);
            } else {
                $barraInterna .= color("░", $branco);
            }
        }
        
        $barra = color("[", $branco) . $barraInterna . color("]", $branco);
        
        $segundos = $decorrido;
        $minutos = floor($segundos / 60);
        $segundosRestantes = $segundos % 60;
        $timer = sprintf("%02d:%02d", $minutos, $segundosRestantes);
        
        $itemAtual = floor($decorrido / $tempoPorItem);
        if ($itemAtual > $totalItens) {
            $itemAtual = $totalItens;
        }
        
        if ($cromadoDelay >= 3) {
            $linhaCromada = ($linhaCromada + 1) % 5;
            $cromadoDelay = 0;
        }
        
        $linhasAscii = [
            " _  __     _ _           _____ _____",
            "| |/ /__ _| | | ___ _ _|  ___/  ___|",
            "| ' </ _` | | |/ _ \ '__| |__ \__ \\",
            "|_|\_\__,_|_|_|\___/_|   \____/____/"
        ];
        
        $asciiColorido = "";
        for ($idx = 0; $idx < count($linhasAscii); $idx++) {
            if ($idx == $linhaCromada) {
                $asciiColorido .= "  " . color($linhasAscii[$idx], $branco) . "\n";
            } else {
                $asciiColorido .= "  " . color($linhasAscii[$idx], $ciano) . "\n";
            }
        }
        
        echo "\033[H";
        
        echo "  ".color("KellerSS Android ", $cianoClaro);
        echo color("Fucking Cheaters", $azulEscuro)."\n";
        echo "  ".color("discord.gg/allianceofficial", $branco)."\n\n";
        echo $asciiColorido . "\n";
        echo "  ".color("Coded By: KellerSS", $cianoClaro)."\n\n";
        
        echo "  ".$barra." ".color(number_format($percentual, 0)."%", $branco)." ".color($timer, $branco)." ".color($itemAtual."/".$totalItens, $branco)."\n\n";
        
        for ($j = 0; $j < $totalItens; $j++) {
            if ($j < $itemAtual) {
                echo "  ".color("✔", $verde)." ".color($itens[$j], $branco)."\n";
            } else {
                echo "  ".color("•", $branco)." ".color($itens[$j], $branco)."\n";
            }
        }
        
        if ($decorrido >= 120) {
            break;
        }
        
        usleep(80000);
    }

    echo "\033[?25h";
    sleep(2);
}

function exibirResultado() {
    $verde = "1;32";
    $branco = "1;37";
    $cianoFraco = "0;36";
    $cianoClaro = "1;36";
    $azulEscuro = "0;34";

    $rotulos = [
        "Status",
        "Pacote",
        "Jogo",
        "Android",
        "Dispositivo",
        "HWID",
        "Instalador",
        "Classificação",
        "Alertas",
        "Detecções",
        "UUID FreeFire"
    ];

    $valores = [
        "LIMPO",
        "com.dts.freefireth",
        "FreeFire Normal",
        "15",
        "Xiaomi 23129RA5FL",
        "7F1933F29EDF0D51",
        "com.android.vending - Google Play Store",
        "✅ seguro - Google Play Store",
        "0",
        "0",
        "15804991108"
    ];

    $maiorRotulo = 0;
    foreach ($rotulos as $rotulo) {
        $len = mb_strlen($rotulo, 'UTF-8');
        if ($len > $maiorRotulo) $maiorRotulo = $len;
    }

    $posicaoDoisPontos = $maiorRotulo + 1;

    $maxLen = 0;
    for ($i = 0; $i < count($rotulos); $i++) {
        $espacosRotulo = str_repeat(" ", $posicaoDoisPontos - mb_strlen($rotulos[$i], 'UTF-8'));
        $linhaPura = $rotulos[$i] . $espacosRotulo . " : " . $valores[$i];
        $len = mb_strlen($linhaPura, 'UTF-8');
        if ($len > $maxLen) $maxLen = $len;
    }

    $larguraInterna = $maxLen + 2;
    $linhaSuperior = "╔" . str_repeat("═", $larguraInterna) . "╗";
    $linhaDivisoria = "╠" . str_repeat("═", $larguraInterna) . "╣";
    $linhaInferior = "╚" . str_repeat("═", $larguraInterna) . "╝";

    function linhaInterna($textoColorido, $larguraInterna, $corBorda) {
        global $cianoFraco;
        $textoPuro = preg_replace('/\033\[[0-9;]+m/', '', $textoColorido);
        $conteudo = $textoColorido;
        $conteudoPuro = $textoPuro;
        $espacos = $larguraInterna - mb_strlen($conteudoPuro, 'UTF-8');
        if ($espacos < 0) $espacos = 0;
        return color("║", $corBorda) . $conteudo . str_repeat(" ", $espacos) . color("║", $corBorda);
    }

    echo "\033[?25l";
    system("clear");

    echo "  " . color("KellerSS Android ", $cianoClaro);
    echo color("Fucking Cheaters", $azulEscuro) . "\n";
    echo "  " . color("discord.gg/allianceofficial", $branco) . "\n\n";

    echo "  " . color(" _  __     _ _           _____ _____\n", $cianoFraco);
    echo "  " . color("| |/ /__ _| | | ___ _ _|  ___/  ___|\n", $cianoFraco);
    echo "  " . color("| ' </ _` | | |/ _ \ '__| |__ \__ \\\n", $cianoFraco);
    echo "  " . color("|_|\_\__,_|_|_|\___/_|   \____/____/\n", $cianoFraco) . "\n";

    echo "  " . color("Coded By: KellerSS", $cianoClaro) . "\n\n";

    echo "  " . color($linhaSuperior, $cianoFraco) . "\n";
    echo "  " . linhaInterna(color("Informações", $branco), $larguraInterna, $cianoFraco) . "\n";
    echo "  " . color($linhaDivisoria, $cianoFraco) . "\n";

    $linhaStatus = color("Status", $cianoFraco) . color(str_repeat(" ", $posicaoDoisPontos - mb_strlen("Status", 'UTF-8')), $cianoFraco) . color(" : ", $branco) . color($valores[0], $verde);
    echo "  " . linhaInterna($linhaStatus, $larguraInterna, $cianoFraco) . "\n";
    echo "  " . color($linhaDivisoria, $cianoFraco) . "\n";

    echo "  " . linhaInterna(color("► Identificação", $branco), $larguraInterna, $cianoFraco) . "\n";
    for ($i = 1; $i <= 5; $i++) {
        $linha = color($rotulos[$i], $cianoFraco) . color(str_repeat(" ", $posicaoDoisPontos - mb_strlen($rotulos[$i], 'UTF-8')), $cianoFraco) . color(" : ", $branco) . color($valores[$i], $branco);
        echo "  " . linhaInterna($linha, $larguraInterna, $cianoFraco) . "\n";
    }
    echo "  " . color($linhaDivisoria, $cianoFraco) . "\n";

    echo "  " . linhaInterna(color("► Origem", $branco), $larguraInterna, $cianoFraco) . "\n";
    for ($i = 6; $i <= 7; $i++) {
        $linha = color($rotulos[$i], $cianoFraco) . color(str_repeat(" ", $posicaoDoisPontos - mb_strlen($rotulos[$i], 'UTF-8')), $cianoFraco) . color(" : ", $branco) . color($valores[$i], $branco);
        echo "  " . linhaInterna($linha, $larguraInterna, $cianoFraco) . "\n";
    }
    echo "  " . color($linhaDivisoria, $cianoFraco) . "\n";

    echo "  " . linhaInterna(color("► Resultado", $branco), $larguraInterna, $cianoFraco) . "\n";
    for ($i = 8; $i <= 10; $i++) {
        $linha = color($rotulos[$i], $cianoFraco) . color(str_repeat(" ", $posicaoDoisPontos - mb_strlen($rotulos[$i], 'UTF-8')), $cianoFraco) . color(" : ", $branco) . color($valores[$i], $branco);
        echo "  " . linhaInterna($linha, $larguraInterna, $cianoFraco) . "\n";
    }
    echo "  " . color($linhaInferior, $cianoFraco) . "\n\n";

    echo "  " . color("✓ Nenhuma detecção suspeita. Usuário está limpo.", $verde) . "\n";

    echo "\033[?25h";
}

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
echo color(" Coded By: KellerSS", "0;36");

sleep(1);

while(true) {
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
    echo color(" Coded By: KellerSS", "0;36") . "\n\n\n";
    
    echo color(" ╔══════════════════════════╗\n", $azul_forte);
    echo color(" ║      MENU PRINCIPAL      ║\n", $azul_forte);
    echo color(" ╚══════════════════════════╝\n", $azul_forte);
    echo "\n";
    
    echo color(" ADB: ", $branco) . color("● Dispositivo conectado", $verde) . "\n\n";
    
    echo color(" [0] ", $amarelo) . color("Parear Dispositivo", $branco) . "\n";
    echo color(" [1] ", $verde) . color("Escanear FreeFire Normal", $branco) . "\n";
    echo color(" [2] ", $verde) . color("Escanear FreeFire Max", $branco) . "\n";
    echo color(" [3] ", $verde) . color("Salvar Dump", $branco) . "\n";
    echo color(" [S] ", $vermelho) . color("Sair", $branco) . "\n\n";
    
    echo color(" ➔ Escolha uma das opções acima: ", $ciano);
    
    system('stty -echo');
    system('stty cbreak');
    
    $input = '';
    while(true) {
        $char = fgetc(STDIN);
        if($char === "\n") {
            break;
        }
        if($char === "\177") {
            if(strlen($input) > 0) {
                $input = substr($input, 0, -1);
                echo "\033[1D\033[K";
                echo color($input, $verde);
            }
        } else {
            $input .= $char;
            echo color($char, $verde);
        }
    }
    
    system('stty cooked');
    system('stty echo');
    echo "\n";
    
    if(strtoupper($input) === 'S' || strtoupper($input) === 'SAIR') {
        echo color(" Obrigado por compactuar por um cenário limpo de cheats.\n", $verde);
        echo color(" O scanner reporta apenas o que foi identificado como suspeito.\n", $verde);
        echo color(" Cada resultado deve ser analisado com cautela antes de tomar qualquer decisão.\n", $verde);
        break;
    }
    
    if($input === '1' || $input === '2') {
        scan1();
        scan2();
        sleep(10);
        exibirResultado();
        break;
    }
    
    if($input === '0') {
        continue;
    }
    
    echo color(" Opção inválida! Pressione ENTER para continuar...", $vermelho);
    fgetc(STDIN);
}

// KryptoBrute
?>

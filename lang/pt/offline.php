<?php

/*
 * Copyright (C) 2025 European Union
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by the Free Software Foundation,
 * either version 3 of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

return [

    'title' => 'Ferramenta IMET offline',
    'version' => 'Versão',
    'description' => '<b>IMET</b> é uma ferramenta de <i>Avaliação da Eficácia da Gestão de Áreas Protegidas (PAME)</i> que permite
        uma avaliação aprofundada de áreas protegidas marinhas e terrestres, independentemente das suas categorias de
        gestão e tipo de governança. Como ferramenta de apoio à decisão, ajuda os gestores de áreas protegidas a tomar
        decisões de gestão baseadas em análise para melhorar os resultados da conservação.',

    'update' => [

        'checking' => 'Procurando atualizações...',
        'available' => 'Nova versão disponível',
        'not_available' => 'Você está usando a versão mais recente.',
        'downloading' => 'Baixando nova versão...',
        'downloaded' => 'Nova versão baixada com sucesso. O aplicativo vai reiniciar para aplicar a atualização.',
        'cancelled' => 'Atualização cancelada.',
        'error' => 'Ocorreu um erro ao obter a atualização',

        'prompt_message' => 'A versão :version está disponível. Deseja atualizar agora?',
        'prompt_detail' => 'A atualização será baixada e, em seguida, o aplicativo será fechado e reiniciado para instalá-la. Salve o seu trabalho antes de continuar e não desligue o computador até que o aplicativo tenha reiniciado.',
        'prompt_accept' => 'Atualizar agora',
        'prompt_later' => 'Mais tarde',

    ],

    'actions' => [
        'proceed' => 'Prosseguir',
        'quit_and_install' => 'Reiniciar para aplicar',
        'applying_updated' => 'O aplicativo vai reiniciar para aplicar a atualização',
        'please_wait' => 'Por favor, aguarde ...',
    ],

    'errors' => [
        'missing_api_token' => 'Token de API ausente',
        'generic' => 'A requisição falhou',
    ],

    'logs' => [
        'logs-title' => 'Registos',
        'logs-info' => 'Esta é a lista dos ficheiros de registo gerados pela aplicação. Pode descarregá-los e enviá-los à equipa de suporte para resolução de problemas.',
        'no_logs' => 'Ainda não foram gerados ficheiros de registo.',
    ],

];

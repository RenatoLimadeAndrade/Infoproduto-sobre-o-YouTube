<?php
    function menu() {
        echo "
            <header id='cabecalho'>
                <img src='img/YouTube_Logo.png' />

                <div class='pesquisa'>
                    <p>Pesquisar</p>
                    <span class='material-icons'>search</span>
                </div>

                <span id='mobile' class='material-icons'>menu</span>
            </header>

            <div id='container_principal'>

                <nav id='menu_lateral_notMobile' class='nav-lateral'>
                    <ul>
                        <li><a href='?pg=".base64_encode('Inicio')."' class='menu-itens'>
                            <img src='img/Capa_Inicio.png' width='120px' >
                            <p>YouTube por dentro: Estudo Computacional</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Apresentacao')."' class='menu-itens'>
                            <img src='img/Capa_Apresentação.png' width='120px' >
                            <p>Como o YouTube surgiu e se tornou um gigante da internet</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Tecnologias')."' class='menu-itens'>
                            <img src='img/Capa_Tecnologias.png' width='120px' >
                            <p>Quais tecnologias que mantém o seu funcionamento?</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Funcionamentos')."' class='menu-itens'>
                            <img src='img/Capa_Funcionamento.jpg' width='120px' >
                            <p>Do Clique à Reprodução: Seus bastidores</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Dados')."' class='menu-itens'>
                            <img src='img/Capa_Dados.jpg' width='120px' >
                            <p>Como armazenam bilhões de videos e informações</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Requisitos')."' class='menu-itens'>
                            <img src='img/Capa_Requisitos.jpg' width='120px' >
                            <p>Requisitos para o YouTube rodar no seu dispositivo</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Referencias')."' class='menu-itens'>
                            <img src='img/Capa_Referencias.png' width='120px' >
                            <p>Fontes e Materiais utilizados na pesquisa</p>
                        </a></li>

                        <h6>© 2026 kamish_dev</h6>
                    </ul>
                </nav>

                <div id='menu_lateral_mobile' class='nav-lateral'>
                    <ul>
                        <li><a href='?pg=".base64_encode('Inicio')."' class='menu-itens'>
                            <img src='img/Capa_Inicio.png' width='120px' >
                            <p>YouTube por dentro: Estudo Computacional</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Apresentacao')."' class='menu-itens'>
                            <img src='img/Capa_Apresentação.png' width='120px' >
                            <p>Como o YouTube surgiu e se tornou um gigante da internet</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Tecnologias')."' class='menu-itens'>
                            <img src='img/Capa_Tecnologias.png' width='120px' >
                            <p>Quais tecnologias que mantém o seu funcionamento?</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Funcionamentos')."' class='menu-itens'>
                            <img src='img/Capa_Funcionamento.jpg' width='120px' >
                            <p>Do Clique à Reprodução: Seus bastidores</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Dados')."' class='menu-itens'>
                            <img src='img/Capa_Dados.jpg' width='120px' >
                            <p>Como armazenam bilhões de videos e informações</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Requisitos')."' class='menu-itens'>
                            <img src='img/Capa_Requisitos.jpg' width='120px' >
                            <p>Requisitos para o YouTube rodar no seu dispositivo</p>
                        </a></li>

                        <li><a href='?pg=".base64_encode('Referencias')."' class='menu-itens'>
                            <img src='img/Capa_Referencias.png' width='120px' >
                            <p>Fontes e Materiais utilizados na pesquisa</p>
                        </a></li>

                        <h6>© 2026 kamish_dev</h6>
                    </ul>
                </div>";
    }


    function corpo() {
        $pg = isset($_GET['pg'])? base64_decode($_GET['pg']):"Inicio";

        switch($pg){
            case "Inicio": include ("paginas/inicio.php"); break;
            case "Apresentacao": include ("paginas/apresentacao.php"); break;
            case "Tecnologias": include ("paginas/tecnologias.php"); break;
            case "Funcionamentos": include ("paginas/funcionamentos.php"); break;
            case "Dados": include ("paginas/dados.php"); break;
            case "Requisitos": include ("paginas/requisitos.php"); break;
            case "Referencias": include ("paginas/referencias.php"); break;
        }
    }
?>

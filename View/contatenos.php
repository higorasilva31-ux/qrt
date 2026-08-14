<?php

    //Nome do Projeto
    namespace Projeto\ti23t\View;

    //Incluindo o cabeçalho...
    include('Includes/cabecalho.php');

?>
<!DOCTYPE html>
<html lang="pt_BR">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entre Acordes</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link href="imagens/img logos/ea_flaticon.png" rel="icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
</head>

<body>
 

 


<!--CONTEÚDO PRINCIPAL-->
  <!--Contato-->
<main >
     <!--TELA DE "CARREGANDO"-->
  <div id="preloader">
    <div class="text-carregando"></div>
    <p class="loading-text">Carregando...</p>
    <div class="loader"></div>
  </div>


  <div id="content" style="display: none;">
  </div>
<section class="contato" id="contato">
  <h1 class="cabecalho"><span>Contate-nos</span></h1>
  <p>Tem alguma dúvida, sugestão, feedback ou encontrou algum erro? Fale com a gente!</p>
  <div class="row">
    <form action="">
      <input type="text" placeholder="Nome" class="box">
      <input type="email" placeholder="E-mail" class="box">
      <textarea name="" placeholder="Digite sua mensagem" id="" class="box" cols="30" rows="10"></textarea>
      <button type="submit"  class="botao" >Enviar mensagem</button>
    </form>
  </div>
</section>

  <!--Review de Pessoas-->
<section class="review" id="review">
  <h1 class="cabecalho"><span>Review e Feedbacks</span></h1>
  <p>Veja o que os nossos clientes estão dizendo sobre nós</p>
  <div class="reviews-container">
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p>Oi! Passando só para elogiar o site. Meu filho é fissurado em super-heróis e eu comprei vários Funko Pop por aqui. Ele ficou maluco de feliz!
                        Produtos de qualidade, entrega rápida e site muito bom. Recomendo a todos os pais de crianças geek que nem o meu, rs. Obrigada!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Jhennifer_Campos.jpg" alt="Usuaria">
        <div class="user-info">
          <h3>Jhennifer Campos</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p>Simplesmente apaixonado pelo site! Sou colecionador de Funko Pop há anos e nunca vi um catálogo tão variado.
                        Encontrei edições limitadas que procurava há meses. Comprei 5 e já quero mais. Parabéns pela curadoria impecável!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Lucas_Campagnolo.jpg" alt="Usuario">
        <div class="user-info">
          <h3>Lucas Campagnolo</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star "></i>
      </div>
      <p>Comprei uma Figure Action do Batman para o meu namorado que é fã desde criança. Ele gostou tanto que até se emocionou.
                        O site é incrível, chegou super rápido e com uma embalagem linda. Agora ele quer me levar em loja física pra conhecer, haha. Recomendo demais!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Aline_Vasconcellos.jpg" alt="Usuaria">
        <div class="user-info">
          <h3>Aline Vasconcellos</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="stars2 fas fa-star"></i>
      </div>
      <p>O site é ótimo, mas poderiam incluir fotos reais dos produtos além das imagens oficiais. 
                        Muitas vezes a pintura varia um pouco e a gente fica na dúvida. De resto, está perfeito!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Carolline_Silva_Santos.jpg" alt="Usuaria">
        <div class="user-info">
          <h3>Carolline Silva Santos</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="stars2 fas fa-star"></i>
      </div>
      <p>O produto chegou lindo e perfeito, mas demorou 2 semanas a mais do que o prazo. O site é muito bom, mas a transportadora deixou a desejar. 
                        Se melhorarem essa parceria, vira 5 estrelas sem dúvida!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Arthur_Gonzales_Ferreira.jpg" alt="Usuario">
        <div class="user-info">
          <h3>Arthur Gonzales Ferreira</h3>
          <span>Ouvinte fiel</span>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="stars2 fas fa-star"></i>
      </div>
      <p>Montei uma estante só com os Mangás de One Piece que comprei no site. Ficou lindo demais!
                        Todo mundo que entra em casa pergunta onde comprei. Obrigado por ajudarem a decorar meu cantinho geek!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Manuella_Bittencourt_Machado.jpg" alt="Usuaria">
        <div class="user-info">
          <h3>Manuella Bittencourt Machado</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p>Adorei o site, já comprei 3 vezes e sempre chega tudo certo! Mas fiquei com uma dúvida: vocês vão repor o Funko Pop do Homem-Aranha edição limitada?
                        Quero comprar mas tá esgotado😢</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Mara_Mazilu.jpg" alt="Usuario">
        <div class="user-info">
          <h3>Mara Mazilu</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>

    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="stars2 fas fa-star"></i>
      </div>
      <p>Passei horas navegando no site, tem Quadrinhos e HQ's de tudo quanto é universo: Marvel, DC, Star Wars, The Boys...
                        É um paraíso geek! Comprei um de cada franquia que gosto e tô feliz demais!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Felipe_Oliveira_Madeiro.jpg" alt="Usuario">
        <div class="user-info">
          <h3>Felipe Oliveira Madeiro</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>

    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
         <!-- Símbolo de Pergunta -->
                    <div class="pergunta">
                        <i class="simbolo-interrogacao"></i>
                        
                    </div>
      </div>
      <p>Quando vocês vão lançar os Mangás da nova temporada de Jujutsu Kaisen?
                        Já estou com o dinheiro separado e o site aberto, só esperando! Se puderem dar uma prévia, eu agradeço!</p>
      <div class="user">
        <img src="../Imagens/Pessoas/Miguel_Regis_Carvalho.jpg" alt="Usuario">
        <div class="user-info">
          <h3>Miguel Regis Carvalho</h3>
        </div>
      </div>
      <span class="fas fa-quote-right"></span>
    </div>


  </div>
</section>
</main>

  <!--Footer-->


<!--SCRIPTS-->
  <script>
  window.addEventListener('load', () =>{
    const preloader = document.getElementById('preloader');
    const content = document.getElementById('content');

    preloader.classList.add('fade-out');
    setTimeout(() =>{
      preloader.style.display = 'none';
      content.style.display = 'block';
      }, 700);
  });
</script>

<?php

        //Incluindo o rodapé (footer)...
        include('Includes/footer.php');

    ?>
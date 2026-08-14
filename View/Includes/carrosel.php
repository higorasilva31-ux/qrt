<!DOCTYPE html>
<!-- Codificação por CodingNepal - www.codingnepalweb.com -->
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cartão deslizante com Bootstrap e SwiperJS</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- SwiperJS CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  
  <!-- Bootstrap Icons (opcional) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- CSS Personalizado -->
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-dark">
    <div class="container swiper-container">
      <div class="slider-wrapper">
        <div class="card-list swiper-wrapper">
          
          <!-- Card 1 -->
          <div class="card-item swiper-slide">
            <div class="card bg-transparent border-0 text-center text-white">
              <img src="images/img-1.jpg" alt="Imagem do usuário" class="user-image rounded-circle mx-auto">
              <div class="card-body">
                <h2 class="card-title h4">James Wilson</h2>
                <p class="card-text text-light-emphasis">Desenvolvedor de Software</p>
                <button class="btn btn-light btn-message">Mensagem</button>
              </div>
            </div>
          </div>
          
          <!-- Card 2 -->
          <div class="card-item swiper-slide">
            <div class="card bg-transparent border-0 text-center text-white">
              <img src="images/img-2.jpg" alt="Imagem do usuário" class="user-image rounded-circle mx-auto">
              <div class="card-body">
                <h2 class="card-title h4">Sarah Johnson</h2>
                <p class="card-text text-light-emphasis">Designer Gráfico</p>
                <button class="btn btn-light btn-message">Mensagem</button>
              </div>
            </div>
          </div>
          
          <!-- Card 3 -->
          <div class="card-item swiper-slide">
            <div class="card bg-transparent border-0 text-center text-white">
              <img src="images/img-3.jpg" alt="Imagem do usuário" class="user-image rounded-circle mx-auto">
              <div class="card-body">
                <h2 class="card-title h4">Michael Brown</h2>
                <p class="card-text text-light-emphasis">Gerente de Projetos</p>
                <button class="btn btn-light btn-message">Mensagem</button>
              </div>
            </div>
          </div>
          
          <!-- Card 4 -->
          <div class="card-item swiper-slide">
            <div class="card bg-transparent border-0 text-center text-white">
              <img src="images/img-4.jpg" alt="Imagem do usuário" class="user-image rounded-circle mx-auto">
              <div class="card-body">
                <h2 class="card-title h4">Emily Davis</h2>
                <p class="card-text text-light-emphasis">Especialista em Marketing</p>
                <button class="btn btn-light btn-message">Mensagem</button>
              </div>
            </div>
          </div>
          
          <!-- Card 5 -->
          <div class="card-item swiper-slide">
            <div class="card bg-transparent border-0 text-center text-white">
              <img src="images/img-5.jpg" alt="Imagem do usuário" class="user-image rounded-circle mx-auto">
              <div class="card-body">
                <h2 class="card-title h4">Christopher Garcia</h2>
                <p class="card-text text-light-emphasis">Cientista de Dados</p>
                <button class="btn btn-light btn-message">Mensagem</button>
              </div>
            </div>
          </div>
          
          <!-- Card 6 -->
          <div class="card-item swiper-slide">
            <div class="card bg-transparent border-0 text-center text-white">
              <img src="images/img-6.jpg" alt="Imagem do usuário" class="user-image rounded-circle mx-auto">
              <div class="card-body">
                <h2 class="card-title h4">Richard Wilson</h2>
                <p class="card-text text-light-emphasis">Designer de Produto</p>
                <button class="btn btn-light btn-message">Mensagem</button>
              </div>
            </div>
          </div>
          
        </div>
        
        <!-- Paginação e Navegação -->
        <div class="swiper-pagination"></div>
        <div class="swiper-slide-button swiper-button-prev"></div>
        <div class="swiper-slide-button swiper-button-next"></div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- SwiperJS JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  
  <!-- Script Personalizado -->
  <script src="script.js"></script>
</body>
</html>
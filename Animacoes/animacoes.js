// Inicialização do Swiper com Bootstrap
const swiper = new Swiper('.slider-wrapper', {
  loop: true,
  grabCursor: true,
  spaceBetween: 30,
  
  // Marcadores de paginação
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
    dynamicBullets: true,
  },
  
  // Setas de navegação
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  
  // Pontos de interrupção responsivos
  breakpoints: {
    0: {
      slidesPerView: 1,
      spaceBetween: 20
    },
    576: {
      slidesPerView: 1,
      spaceBetween: 20
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 25
    },
    992: {
      slidesPerView: 2,
      spaceBetween: 30
    },
    1200: {
      slidesPerView: 3,
      spaceBetween: 30
    }
  },
  
  // Efeitos adicionais
  speed: 400,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
    pauseOnMouseEnter: true,
  },
});

// Adicionar interatividade com Bootstrap
document.addEventListener('DOMContentLoaded', function() {
  // Adicionar tooltips do Bootstrap nos botões (opcional)
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
  
  // Adicionar classe de animação aos cards
  const cards = document.querySelectorAll('.card-item');
  cards.forEach((card, index) => {
    card.addEventListener('mouseenter', function() {
      this.querySelector('.card').classList.add('shadow-lg');
    });
    card.addEventListener('mouseleave', function() {
      this.querySelector('.card').classList.remove('shadow-lg');
    });
  });
});
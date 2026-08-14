//Script de Animação da tela de "Carregando"
window.addEventListener("load", function(){
  const preloader = document.getElementById('preloader');
  setTimeout(() => {
    preloader.classList.add('fade-out');
    preloader.addEventListener('transitionend', () => {
      preloader.style.display = 'none';
    });
  }, 2000);
});

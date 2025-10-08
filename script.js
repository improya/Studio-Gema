document.addEventListener('DOMContentLoaded', function() {
  // Menú hamburguesa
  const hamburger = document.querySelector('.hamburger');
  const nav = document.querySelector('.nav');
  
  hamburger.addEventListener('click', function() {
    this.classList.toggle('active');
    nav.classList.toggle('active');
  });
  
  // Cerrar menú al hacer clic en un enlace
  const navLinks = document.querySelectorAll('.nav a');
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      hamburger.classList.remove('active');
      nav.classList.remove('active');
    });
  });
  
  // Scroll suave
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      if(this.getAttribute('href') !== '#') {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
          });
        }
      }
    });
  });
  
  // Scroll down button
  const scrollDown = document.querySelector('.scroll-down');
  if (scrollDown) {
    scrollDown.addEventListener('click', () => {
      window.scrollTo({
        top: document.querySelector('#nosotros').offsetTop - 80,
        behavior: 'smooth'
      });
    });
  }
  
  // Header scroll effect
  const header = document.querySelector('.header');
  window.addEventListener('scroll', function() {
    if (window.scrollY > 100) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });
  
  // Back to top button
  const backToTop = document.querySelector('.back-to-top');
  window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
      backToTop.classList.add('active');
    } else {
      backToTop.classList.remove('active');
    }
  });
  
  backToTop.addEventListener('click', function() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  
  // Animaciones con GSAP
  gsap.registerPlugin(ScrollTrigger);
  
  // Animación para la sección Nosotros
  gsap.from('.nosotros-imagen', {
    scrollTrigger: {
      trigger: '.nosotros',
      start: 'top 80%',
      toggleActions: 'play none none none'
    },
    x: -100,
    opacity: 0,
    duration: 1
  });
  
  gsap.from('.nosotros-texto', {
    scrollTrigger: {
      trigger: '.nosotros',
      start: 'top 80%',
      toggleActions: 'play none none none'
    },
    x: 100,
    opacity: 0,
    duration: 1,
    delay: 0.3
  });
  
  // Animación para la galería
  gsap.from('.gallery-item', {
    scrollTrigger: {
      trigger: '.galeria',
      start: 'top 80%',
      toggleActions: 'play none none none'
    },
    y: 50,
    opacity: 0,
    duration: 0.6,
    stagger: 0.1
  });
  
  // Animación para la sección de ubicación
  gsap.from(".mapa-container", {
    scrollTrigger: {
      trigger: ".ubicacion",
      start: "top 70%",
      toggleActions: "play none none none"
    },
    opacity: 0,
    y: 100,
    duration: 1,
    ease: "power3.out"
  });
  
  gsap.from(".info-ubicacion p", {
    scrollTrigger: {
      trigger: ".ubicacion",
      start: "top 60%",
      toggleActions: "play none none none"
    },
    opacity: 0,
    y: 30,
    duration: 0.8,
    stagger: 0.2,
    delay: 0.3,
    ease: "power3.out"
  });
  
// Modificamos el efecto parallax para que funcione con video
const heroBg = document.querySelector('.hero-background');
window.addEventListener('scroll', function() {
  const scrollPosition = window.scrollY;
  if(heroBg.tagName === 'VIDEO') {
    heroBg.style.transform = `translate(-50%, -50%) scale(${1 + scrollPosition * 0.0005})`;
  } else {
    heroBg.style.transform = `scale(${1 + scrollPosition * 0.0005})`;
  }
});
  
  // Efecto de carga inicial
  gsap.from('.hero-overlay', {
    opacity: 0,
    y: 50,
    duration: 1.5,
    ease: 'power3.out'
  });

  /* ================== */
  /* EFECTOS DE DIAMANTE */
  /* ================== */
  
  // Efecto de reflejo que sigue al mouse
  const reflection = document.getElementById('diamondReflection');
  document.addEventListener('mousemove', (e) => {
    const x = e.clientX;
    const y = e.clientY;
    reflection.style.setProperty('--x', `${x}px`);
    reflection.style.setProperty('--y', `${y}px`);
  });

  // Activar efecto de diamante al mover el mouse
  document.body.classList.add('diamond-effect');

  // Crear destellos aleatorios
  function createSparkle() {
    const sparkle = document.createElement('div');
    sparkle.className = 'diamond-sparkle';
    sparkle.style.left = `${Math.random() * 100}%`;
    sparkle.style.top = `${Math.random() * 100}%`;
    sparkle.style.animationDelay = `${Math.random() * 2}s`;
    document.body.appendChild(sparkle);
    
    // Eliminar después de la animación
    setTimeout(() => {
      sparkle.remove();
    }, 2000);
  }

  // Crear destellos periódicamente
  setInterval(createSparkle, 300);

  // Destellos adicionales al hacer hover en elementos importantes
  const importantElements = document.querySelectorAll(
    '.gallery-item, .nosotros-imagen, .mapa-container, .social-icons a, .back-to-top'
  );

  importantElements.forEach(el => {
    el.addEventListener('mouseenter', () => {
      // Crear múltiples destellos alrededor del elemento
      const rect = el.getBoundingClientRect();
      for (let i = 0; i < 5; i++) {
        const sparkle = document.createElement('div');
        sparkle.className = 'diamond-sparkle';
        sparkle.style.left = `${rect.left + (Math.random() * rect.width)}px`;
        sparkle.style.top = `${rect.top + (Math.random() * rect.height)}px`;
        sparkle.style.width = `${4 + Math.random() * 4}px`;
        sparkle.style.height = sparkle.style.width;
        document.body.appendChild(sparkle);
        
        setTimeout(() => {
          sparkle.remove();
        }, 2000);
      }
    });
  });

  // Añadir clase de efecto diamante a elementos
  const diamondElements = document.querySelectorAll(
    '.gallery-item, .nosotros-imagen, .mapa-container, .social-icons a, .back-to-top'
  );

  diamondElements.forEach(el => {
    // Ángulo aleatorio para el efecto de corte
    const angle = Math.random() * 90 - 45; // Entre -45 y 45 grados
    el.style.setProperty('--angle', `${angle}deg`);
  });

  // Efecto especial para el título principal
  const mainTitle = document.querySelector('.hero-title');

  // Efecto de destello al cargar
  gsap.to(".hero-overlay", {
    duration: 0.5,
    opacity: 1,
    scale: 1,
    ease: "power2.out",
    onStart: function() {
      // Destellos iniciales
      for (let i = 0; i < 10; i++) {
        setTimeout(() => {
          createSparkle();
        }, i * 100);
      }
    }
  });
});
// Parallax effect for .parallax-box elements using data-speed attributes
(function(){
  const boxes = document.querySelectorAll('.parallax-box');
  let ticking = false;

  function update() {
    const scrolled = window.scrollY;
    boxes.forEach(box => {
      const speed = parseFloat(box.getAttribute('data-speed') || '0.5');
      // move background/content opposite to scroll for parallax illusion
      const y = Math.round(scrolled * speed);
      // apply translate on the inner content for smoother performance
      box.style.transform = `translate3d(0, ${y}px, 0)`;
    });
    ticking = false;
  }

  function onScroll(){
    if(!ticking){
      window.requestAnimationFrame(update);
      ticking = true;
    }
  }

  window.addEventListener('scroll', onScroll, {passive:true});

  // small optimization: initial position
  update();
})();

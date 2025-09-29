<div class="w-full p-3 lg:p-10 mx-auto relative">
  <div class="relative w-full h-96 overflow-hidden rounded-lg bg-[#F1F5F9]">
    <!-- Slider container (row with gap) -->
    <div id="slider" class="flex w-full h-full gap-10 will-change-transform">
      {{-- SLIDER 1 --}}
      <div class="relative slide w-full h-full flex-shrink-0">
        <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="w-full h-full object-cover rounded-lg">
        <div class="hidden absolute lg:flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-40 h-16 w-fit px-2 right-0 bottom-0
                 after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
               before:aspect-square before:content-[''] before:-bottom-[0.50px] before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1.07rem)] before:w-[1.07rem]
          " >
        <div class="flex items-center gap-5">
          
          <form action="" method="POST">
            <button type="submit" class="bg-indigo-500 font-medium lg:text-lg px-4 py-2 text-base lg:px-10 lg:py-3 rounded-lg cursor-pointer text-white" >
              <span class="" > View Details</span>
            </button>
          </form>
        </div>

        </div>
      </div>

      {{-- SLIDER 2 --}}
      <div class="relative slide w-full h-full flex-shrink-0">
        <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="w-full h-full object-cover rounded-lg">
        <div class="hidden absolute lg:flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-40 h-16 w-fit px-2 right-0 bottom-0
                 after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
               before:aspect-square before:content-[''] before:-bottom-[0.50px] before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1.07rem)] before:w-[1.07rem]
          " >
        <div class="flex items-center gap-5">
          
          <form action="" method="POST">
            <button type="submit" class="bg-indigo-500 font-medium lg:text-lg px-4 py-2 text-base lg:px-10 lg:py-3 rounded-lg cursor-pointer text-white" >
              <span class="" > View Details</span>
            </button>
          </form>
        </div>

        </div>
      </div>

      {{-- SLIDER 3 --}}
      <div class="relative slide w-full h-full flex-shrink-0">
        <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="w-full h-full object-cover rounded-lg">
        <div class="hidden absolute lg:flex items-center justify-center bg-[#F1F5F9] rounded-tl-xl z-40 h-16 w-fit px-2 right-0 bottom-0
                 after:aspect-square after:content-[''] after:-top-4 after:right-0 after:absolute after:rotate-180 after:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1rem)] after:w-[1rem]
               before:aspect-square before:content-[''] before:-bottom-[0.50px] before:-left-4 before:absolute before:rotate-180 before:bg-[radial-gradient(circle_at_100%_100%,transparent_0.95rem,#F1F5F9_1.07rem)] before:w-[1.07rem]
          " >
        <div class="flex items-center gap-5">
          
          <form action="" method="POST">
            <button type="submit" class="bg-indigo-500 font-medium lg:text-lg px-4 py-2 text-base lg:px-10 lg:py-3 rounded-lg cursor-pointer text-white" >
              <span class="" > View Details</span>
            </button>
          </form>
        </div>

        </div>
      </div>
    </div>

    <!-- Bullets -->
    <div class="absolute bottom-3 max-sm:left-[25%] sm:left-1/2 -translate-x-1/2 flex gap-3 z-20">
      <div class="relative w-6 h-2 rounded-full bg-white/50 overflow-hidden opacity-50">
        <div class="progress h-full bg-indigo-500 w-0"></div>
      </div>
      <div class="relative w-6 h-2 rounded-full bg-white/50 overflow-hidden opacity-50">
        <div class="progress h-full bg-indigo-500 w-0"></div>
      </div>
      <div class="relative w-6 h-2 rounded-full bg-white/50 overflow-hidden opacity-50">
        <div class="progress h-full bg-indigo-500 w-0"></div>
      </div>
    </div>
  </div>

  <!-- Prev Button (moved outside overflow) -->
  <button id="prev" class="absolute cursor-pointer -left-1 lg:left-5 top-1/2 -translate-y-1/2 bg-[#F1F5F9] text-white p-2 rounded-full z-30">
    <svg class="w-5 h-5 text-[#1E1E1E] hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
  </button>

  <!-- Next Button (moved outside overflow) -->
  <button id="next" class="absolute cursor-pointer -right-1 lg:right-5 top-1/2 -translate-y-1/2 bg-[#F1F5F9] text-white p-2 rounded-full z-30">
    <svg class="w-5 h-5 text-[#1E1E1E] hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
    </svg>
  </button>
</div>

<style>
  .progress.running { animation: fill 5s linear forwards; }
  @keyframes fill { from { width: 0%; } to { width: 100%; } }
</style>

<script>
  const slider = document.getElementById("slider");
  const bullets = document.querySelectorAll(".progress");
  const bulletWrappers = document.querySelectorAll(".absolute.bottom-3 .relative");

  const total = slider.children.length;
  let current = 0;
  let interval;
  let isAnimating = false;

  function getStep() {
    const first = slider.querySelector(".slide");
    const w = first.getBoundingClientRect().width;
    const styles = getComputedStyle(slider);
    const gap = parseFloat(styles.columnGap || styles.gap || 0) || 0;
    return w + gap;
  }

  function updateBullets(next) {
    bulletWrappers.forEach((wrapper, i) => {
      if (i === next) {
        wrapper.style.opacity = "1";
        wrapper.style.filter = "brightness(1)";
      } else {
        wrapper.style.opacity = "0.5";
        wrapper.style.filter = "brightness(0.6)";
      }
    });
  }

  function resetBullets() {
    bullets.forEach(b => {
      b.classList.remove("running");
      b.style.width = "0%";
    });
  }

  function startBullet(next) {
    bullets[next].classList.add("running");
  }

  function slideNext() {
    if (isAnimating) return;
    isAnimating = true;
    resetBullets();

    const step = getStep();
    slider.style.transition = "transform 700ms ease-in-out";
    slider.style.transform = `translateX(-${step}px)`;

    const onEnd = () => {
      slider.removeEventListener("transitionend", onEnd);
      slider.appendChild(slider.firstElementChild);
      slider.style.transition = "none";
      slider.style.transform = "translateX(0)";
      void slider.offsetWidth;
      isAnimating = false;
    };
    slider.addEventListener("transitionend", onEnd);

    current = (current + 1) % total;
    startBullet(current);
    updateBullets(current);
  }

  function slidePrev() {
    if (isAnimating) return;
    isAnimating = true;
    resetBullets();

    const step = getStep();
    slider.style.transition = "none";
    slider.prepend(slider.lastElementChild);
    slider.style.transform = `translateX(-${step}px)`;

    requestAnimationFrame(() => {
      slider.style.transition = "transform 700ms ease-in-out";
      slider.style.transform = "translateX(0)";
    });

    const onEnd = () => {
      slider.removeEventListener("transitionend", onEnd);
      isAnimating = false;
    };
    slider.addEventListener("transitionend", onEnd);

    current = (current - 1 + total) % total;
    startBullet(current);
    updateBullets(current);
  }

  function nextSlide() { slideNext(); }
  function prevSlide() { slidePrev(); }

  function startAuto() {
    startBullet(current);
    updateBullets(current);
    interval = setInterval(nextSlide, 5000);
  }

  function restartAuto() {
    clearInterval(interval);
    startAuto();
  }

  document.getElementById("next").addEventListener("click", () => {
    nextSlide();
    restartAuto();
  });
  document.getElementById("prev").addEventListener("click", () => {
    prevSlide();
    restartAuto();
  });

  startAuto();

  window.addEventListener("resize", () => {
    if (!isAnimating) {
      slider.style.transition = "none";
      slider.style.transform = "translateX(0)";
    }
  });
</script>

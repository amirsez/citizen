const menuToggle = document.getElementById("menuToggle");
const mainNav = document.getElementById("mainNav");

menuToggle.addEventListener("click", function () {
    if (mainNav.classList.contains("max-h-0")) {
        // باز کردن
        mainNav.classList.remove("max-h-0", "opacity-0", "p-0");
        mainNav.classList.add("max-h-[500px]", "opacity-100", "p-4");
    } else {
        // بستن
        mainNav.classList.remove("max-h-[500px]", "opacity-100", "p-4");
        mainNav.classList.add("max-h-0", "opacity-0", "p-0");
    }
});



(() => {
    "use strict";

    const slides = Array.from(document.querySelectorAll(".slide"));
    const desktopVideo = document.getElementById("bgVideo");
    const mobileVideo = document.getElementById("bgVideoMB");

    if (!slides.length || !desktopVideo || !mobileVideo) return;

    const mobileQuery = window.matchMedia("(max-width: 767px)");
    const baseClasses = [
        "min-w-25", "max-w-25", "md:min-w-40", "md:max-w-40"
    ];
    const activeClasses = [
        "min-w-[calc(100vw-1.5rem)]",
        "max-w-[calc(100vw-1.5rem)]",
        "md:min-w-[31.25rem]",
        "md:max-w-[31.25rem]"
    ];

    let current = 0;
    let timer = null;

    function updateBackgroundVideo(slide) {
        const isMobile = mobileQuery.matches;
        const videoElement = isMobile ? mobileVideo : desktopVideo;
        const otherVideo = isMobile ? desktopVideo : mobileVideo;
        const videoUrl = isMobile ? slide.dataset.mobileVideo : slide.dataset.video;

        otherVideo.pause();

        if (!videoUrl) {
            console.error("ویدیوی این اسلاید برای این اندازه صفحه تعریف نشده است.");
            return;
        }

        const absoluteUrl = new URL(videoUrl, document.baseURI).href;
        if (videoElement.src !== absoluteUrl) {
            videoElement.src = videoUrl;
            videoElement.load();
        }

        const playPromise = videoElement.play();
        if (playPromise && typeof playPromise.catch === "function") {
            playPromise.catch(error => console.warn("پخش ویدیو انجام نشد:", error));
        }
    }

    function centerSlide(slide) {
        if (!mobileQuery.matches) return;

        window.requestAnimationFrame(() => {
            const track = slide.parentElement;
            const slideRect = slide.getBoundingClientRect();
            const trackRect = track.getBoundingClientRect();

            const offset =
                (slideRect.left + slideRect.width / 2) -
                (trackRect.left + trackRect.width / 2);

            track.scrollBy({ left: offset, behavior: "smooth" });
        });
    }


    function changeSlide(index) {
        if (index < 0 || index >= slides.length) return;

        const isMobile = mobileQuery.matches;

        slides.forEach(slide => {
            const title = slide.querySelector(".slider_title");
            const image = slide.querySelector(".slider_image");
            const content = slide.querySelector(".slide-content");

            slide.classList.remove("active", ...activeClasses);
            slide.classList.add(...baseClasses);

            if (isMobile) {
                // In mobile, every card stays expanded; only the centered
                // slide changes the background video.
                slide.classList.add(...activeClasses);
                slide.classList.remove(...baseClasses);
                title?.classList.add("hidden");
                image?.classList.add("scale-110");
                content?.classList.remove("hidden");
                content?.classList.add("flex");
            } else {
                title?.classList.remove("hidden");
                image?.classList.remove("scale-110");
                content?.classList.add("hidden");
                content?.classList.remove("flex");
            }
        });

        const activeSlide = slides[index];
        activeSlide.classList.add("active");

        if (!isMobile) {
            const activeTitle = activeSlide.querySelector(".slider_title");
            const activeImage = activeSlide.querySelector(".slider_image");
            const activeContent = activeSlide.querySelector(".slide-content");

            activeSlide.classList.add(...activeClasses);
            activeSlide.classList.remove(...baseClasses);
            activeTitle?.classList.add("hidden");
            activeImage?.classList.add("scale-110");
            activeContent?.classList.remove("hidden");
            activeContent?.classList.add("flex");
        }

        current = index;
        updateBackgroundVideo(activeSlide);
        centerSlide(activeSlide);
    }

    function startSlider() {
        window.clearInterval(timer);
        timer = window.setInterval(() => {
            changeSlide((current + 1) % slides.length);
        }, 5000);
    }

    slides.forEach((slide, index) => {
        slide.addEventListener("click", () => {
            changeSlide(index);
            startSlider();
        });
    });

    const handleBreakpointChange = () => changeSlide(current);
    if (mobileQuery.addEventListener) {
        mobileQuery.addEventListener("change", handleBreakpointChange);
    } else {
        mobileQuery.addListener(handleBreakpointChange);
    }

    const track = slides[0].parentElement;
    let scrollTimer;

    track.addEventListener("scroll", function () {
        if (!mobileQuery.matches) return;

        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(function () {
            const middle = window.innerWidth / 2;

            slides.forEach(function (slide, index) {
                const rect = slide.getBoundingClientRect();

                if (rect.left < middle && rect.right > middle && index !== current) {
                    changeSlide(index);
                    startSlider();
                }
            });
        }, 150);
    });

    changeSlide(0);
    startSlider();
})();





    /*
      بعداً اطلاعات را از دیتابیس/API بگیر و همین آرایه را با داده‌های واقعی جایگزین کن.
      ساختار هر محصول:
      { id, name, description, price, image }
      image می‌تواند آدرس عکس باشد؛ اگر خالی باشد جای عکس خالی می‌ماند.
    */
    let products = [
      { id: 1, name: "نام محصول اول", description: "توضیحات کوتاه محصول اول", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_1.webp" },
      { id: 2, name: "نام محصول دوم", description: "توضیحات کوتاه محصول دوم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_2.webp" },
      { id: 3, name: "نام محصول سوم", description: "توضیحات کوتاه محصول سوم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_3.webp" },
      { id: 4, name: "نام محصول چهارم", description: "توضیحات کوتاه محصول چهارم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_4.webp" },
      { id: 5, name: "نام محصول پنجم", description: "توضیحات کوتاه محصول پنجم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_5.webp" },
      { id: 6, name: "نام محصول ششم", description: "توضیحات کوتاه محصول ششم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_6.webp" },
      { id: 7, name: "نام محصول هفتم", description: "توضیحات کوتاه محصول هفتم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_10.webp" },
      { id: 8, name: "نام محصول هشتم", description: "توضیحات کوتاه محصول هشتم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_7.webp" },
      { id: 9, name: "نام محصول نهم", description: "توضیحات کوتاه محصول نهم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_8.webp" },
      { id: 10, name: "نام محصول دهم", description: "توضیحات کوتاه محصول دهم", price: "26.555.000", off : "25.000.000", image: "./assets/img/product/product_9.webp" }
    ];

    const viewport = document.getElementById("productViewport");
    const track = document.getElementById("productTrack");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const counter = document.getElementById("slideCounter");

    const total = products.length;
    let activePhysicalIndex = total + 2; // شروع روی محصول سوم از نسخه میانی
    let isLocked = false;
    let autoTimer = null;
    let lockTimer = null;
    let normalizeTimer = null;
    let startX = 0;
    let startY = 0;
    let pointerDown = false;
    let dragged = false;

    const faNumber = (value) => new Intl.NumberFormat("fa-IR").format(value);
    const logicalIndex = (physicalIndex) => ((physicalIndex % total) + total) % total;

    function visibleCount() {
      return window.matchMedia("(max-width: 767px)").matches ? 3 : 5;
    }

    function cardMarkup(product, physicalIndex) {
      return `
        <a href="#" data-physical-index="${physicalIndex}"
          class="product-card shrink-0 px-2 text-center transition-all duration-700 ease-in-out"
          style="width:${100 / visibleCount()}%;"
          aria-label="${product.name}">
          <div class="card-visual mx-auto flex aspect-[3/4] w-full items-center justify-center mb-10 overflow-hidden rounded-2xl transition-all duration-700 ease-in-out">
            ${product.image
              ? `<img src="${product.image}" alt="${product.name}" draggable="false" class="h-full w-full object-contain p-3">`
              : `<div class="flex h-full w-full flex-col items-center justify-center gap-3 text-neutral-700"></div>`}
          </div>
          <div class="product-info mx-auto max-h-0 max-w-xs opacity-0 transition-all duration-500 ease-in-out" aria-hidden="true">
            <p class="product-name mt-4 text-sm font-bold text-neutral-700 sm:text-2xl"></p>
            <p class="product-description mt-2 text-xs leading-6 text-neutral-400 sm:text-sm"></p>
            <div class="flex items-center justify-center gap-5 mt-3">
                <p class="product-price text-lg font-bold text-zinc-700"></p>
                <del class="product-off text-lg font-bold text-zinc-700"></del>
            </div>
            <div class="w-full flex items-center justify-center text-sm sm:text-base bg-[#C8102E] text-white py-3 rounded-md mt-3">مشاهده محصول</div>
          </div>
        </a>`;
    }

    function buildCards() {
      // سه نسخه پشت سر هم؛ نسخه میانی محدوده اصلی حرکت است.
      track.innerHTML = [0, 1, 2].map(copy =>
        products.map((product, index) => cardMarkup(product, copy * total + index)).join("")
      ).join("");
      updateCards(false);
    }

    function setTrackPosition(animate = true) {
      if (!animate) {
        track.style.transition = "none";
      } else {
        track.style.transition = "";
      }
      const cardWidth = viewport.clientWidth / visibleCount();
      const offset = (viewport.clientWidth / 2) - ((activePhysicalIndex + 0.5) * cardWidth);
      track.style.transform = `translate3d(${offset}px, 0, 0)`;

      if (!animate) {
        // اعمال فوری موقعیت بدون انیمیشن و سپس بازگرداندن ترنزیشن
        track.getBoundingClientRect();
        track.style.transition = "";
      }
    }

    function updateCards(animate = true) {
      const cards = [...track.querySelectorAll(".product-card")];
      const count = visibleCount();

      cards.forEach((card, physicalIndex) => {
        const product = products[logicalIndex(physicalIndex)];
        const active = physicalIndex === activePhysicalIndex;
        card.style.width = `${100 / count}%`;
        card.classList.toggle("opacity-90", !active);
        card.classList.toggle("opacity-100", active);
        card.style.transform = active ? "scale(1)" : "scale(.82)";

        const visual = card.querySelector(".card-visual");
        visual.classList.toggle(active);
        visual.classList.toggle(!active);
        visual.classList.toggle(active);
        visual.classList.toggle(!active);

        const info = card.querySelector(".product-info");
        info.classList.toggle("max-h-40", active);
        info.classList.toggle("opacity-100", active);
        info.classList.toggle("max-h-0", !active);
        info.classList.toggle("opacity-0", !active);
        info.setAttribute("aria-hidden", String(!active));

        if (active) {
          card.querySelector(".product-name").textContent = product.name;
          card.querySelector(".product-description").textContent = product.description;
          card.querySelector(".product-price").textContent = product.price;
          card.querySelector(".product-off").textContent = product.off;
        }
      });

      setTrackPosition(animate);
      counter.textContent = `${faNumber(logicalIndex(activePhysicalIndex) + 1).padStart(2, "۰")} / ${faNumber(total).padStart(2, "۰")}`;
      prevBtn.disabled = isLocked;
      nextBtn.disabled = isLocked;
    }

    function normalizeToMiddleCopy() {
      const logical = logicalIndex(activePhysicalIndex);
      const middleIndex = total + logical;
      if (activePhysicalIndex !== middleIndex) {
        activePhysicalIndex = middleIndex;
        updateCards(false);
      }
    }

    function resetAutoTimer() {
      clearInterval(autoTimer);
      autoTimer = setInterval(() => {
        if (!isLocked) moveBy(1);
      }, 5000);
    }

    function moveBy(direction) {
      if (isLocked || total < 2) return;

      isLocked = true;
      activePhysicalIndex += direction;
      updateCards(true);
      prevBtn.disabled = true;
      nextBtn.disabled = true;

      clearTimeout(normalizeTimer);
      normalizeTimer = setTimeout(normalizeToMiddleCopy, 730);

      clearTimeout(lockTimer);
      lockTimer = setTimeout(() => {
        isLocked = false;
        updateCards();
      }, 1000);

      resetAutoTimer();
    }

    prevBtn.addEventListener("click", () => moveBy(-1));
    nextBtn.addEventListener("click", () => moveBy(1));

    // کشیدن افقی با انگشت یا ماوس؛ هر بار فقط یک محصول جابه‌جا می‌شود.
    viewport.addEventListener("pointerdown", (event) => {
      if (event.pointerType === "mouse" && event.button !== 0) return;
      pointerDown = true;
      dragged = false;
      startX = event.clientX;
      startY = event.clientY;
    });

    viewport.addEventListener("pointerup", (event) => {
      if (!pointerDown) return;
      pointerDown = false;
      const dx = event.clientX - startX;
      const dy = event.clientY - startY;
      if (Math.abs(dx) < 35 || Math.abs(dx) < Math.abs(dy) * 1.2) return;
      dragged = true;
      if (dx < 0) moveBy(1);
      else moveBy(-1);
    });

    viewport.addEventListener("pointercancel", () => { pointerDown = false; });
    viewport.addEventListener("click", (event) => {
      if (dragged) {
        event.preventDefault();
        event.stopPropagation();
        dragged = false;
      }
    }, true);

    window.addEventListener("resize", () => updateCards(false));

    buildCards();
    resetAutoTimer();






    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    let activeTab = 0;
    tabButtons.forEach((button, index) => {
        button.addEventListener('click', () => {
            if (activeTab === index) return;
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
            });
            tabContents.forEach(content => {
                content.classList.remove('active');
            });
            button.classList.add('active');
            tabContents[index].classList.add('active');
            activeTab = index;
        });
    });




    document.querySelectorAll(".fade-up").forEach((el) => {
      new IntersectionObserver(
        ([e]) => {
          if (e.isIntersecting){
              e.target.classList.add("show");
                observe.unobserve(e.target);
            } 
        },
        { threshold: 0.40 }
      ).observe(el);
    });

    const tabButtons2 = document.querySelectorAll('.tab-btn-2');
    const tabContents2 = document.querySelectorAll('.tab-content-2');
    let activeTab2 = 0;
    tabButtons2.forEach((button, index) => {
        button.addEventListener('click', () => {
            if (activeTab2 === index) return;
            tabButtons2.forEach(btn => {
                btn.classList.remove('active-2');
            });
            tabContents2.forEach(content => {
                content.classList.remove('active-2');
            });
            button.classList.add('active-2');
            tabContents2[index].classList.add('active-2');
            activeTab2 = index;
        });
    });
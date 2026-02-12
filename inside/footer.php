<footer class="footer">
  <div class="container">
    <div class="footer-container">

      <!-- LEFT -->
      <div class="footer-col">
        <img src="assets/img/FINAL-LOGO-(1).png" alt="Shriji Group" class="footer-logo" />

        <p class="rera lmk">
          <span class="hgt "><i class="fa-solid fa-id-card"></i></span>

          WBRERA/P/SOU/2025/003374
          <!-- Project RERA No: WBRERA/P/SOU/2025/003374
          An ISO 9001:2015 Certified Company -->

        </p>

        <ul class="footer-list">
          <!-- <li>
            <a href="https://maps.google.com/?q=Panchwati Complex VIP Road Kolkata" target="_blank">
              <i class="fa-solid fa-location-dot"></i>
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat, perferendis?
            </a>
          </li> -->

          <!-- <li>
            <a href="mailto:marketing@shrijigroup.net">
              <i class="fa-solid fa-envelope"></i>
              info@.net
            </a>
          </li> -->

          <!-- <li>
            <a href="#">
              <i class="fa-solid fa-lock"></i>
              Privacy Policy
            </a>
          </li> -->
        </ul>
      </div>

      <!-- CENTER -->
      <div class="footer-col center">
        <p class="footer-title">PREFERRED PARTNER:</p>
        <img src="assets/img/images-dev.png" alt="NK Realtors" class="partner-logo" />

        <p class="phone">
          <a href="tel:+91 9147148584">
            <i class="fa-solid fa-phone"></i>
            +91 9147148584
          </a>
        </p>

        <p class="rera">
          <span class="hgt"><i class="fa-solid fa-id-card"></i></span>

          WBRERA/RA/KOL/2023/000014
          <!-- Project RERA No: WBRERA/P/SOU/2025/003374
          An ISO 9001:2015 Certified Company -->

        </p>

        <p class="email">
          <a href="mailto:riddhisiddhidevelopers@gmail.com">
            <i class="fa-solid fa-envelope"></i>
            riddhisiddhidevelopers@gmail.com
          </a>
        </p>

        <div class="social-icons">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>

      <!-- RIGHT -->
      <div class="footer-col">
        <!-- <p><span class="dvd">Architect:</span> Lorem ipsum dolor sit amet.</p>
        <p><span class="dvd">Structural Engineer:</span> Lorem ipsum dolor sit amet.</p> -->
        <p class="site">
          <span class="dvd">Site:</span> Bantala, Hatisala, West Bengal 700135
        </p>

        <h4 class="approved-title">Approved By</h4>
        <div class="bank-logos">
          <img src="assets/img/Sbi_logo.svg.png" alt="SBI" />
          <img src="assets/img/download-bank.png" alt="HDFC" />
          <img src="assets/img/LIC_Housing_Finance_logo.png" alt="LIC Housing" />
          <img src="assets/img/punjab-national-bank-pnb-bank-logo-free-free-vector.jpg" alt="pnb" />
          <img src="assets/img/images-banko-of.png" alt="Bank of Baroda" />
          <img src="assets/img/images-ban-maha.png" alt="Bank of Maharashtra" />
        </div>
      </div>




    </div>
    <div class="footer-bottom">
      <p>
        © 2026 Ridhi Sidhi Realty. All Rights Reserved.
      </p>
    </div>
  </div>



</footer>







<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Fancybox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>


<script src="assets/js/main.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
  const lightbox = GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: true,
    zoomable: true,
  });
</script>


<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Enable submenu toggle on click
    document.querySelectorAll('.dropdown-submenu > a').forEach(function(element) {
      element.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        let nextMenu = this.nextElementSibling;
        if (nextMenu && nextMenu.classList.contains('dropdown-menu')) {
          nextMenu.classList.toggle('show');
        }
      });
    });

    // Close submenu when clicking outside
    document.addEventListener('click', function() {
      document.querySelectorAll('.dropdown-submenu .dropdown-menu.show').forEach(function(menu) {
        menu.classList.remove('show');
      });
    });
  });
</script>


<!-- <script>
const leftImg = document.getElementById('leftImg');
const rightImg = document.getElementById('rightImg');
const centerImg = document.getElementById('centerImg');

function updateGallery() {
  const gallery = document.getElementById('gallery');
  const rect = gallery.getBoundingClientRect();
  const windowHeight = window.innerHeight;

  // Trigger when gallery is in the center of viewport
  const inView = rect.top < windowHeight * 0.7 && rect.bottom > windowHeight * 0.3;

  if (inView) {
    // scroll down: slide side images out from behind center
    leftImg.style.opacity = '1';
    rightImg.style.opacity = '1';

    const leftX = - (centerImg.offsetWidth / 2 + leftImg.offsetWidth / 2 + 30);
    const rightX = centerImg.offsetWidth / 2 + rightImg.offsetWidth / 2 + 30;

    leftImg.style.transform = `translateY(-50%) translateX(${leftX}px)`;
    rightImg.style.transform = `translateY(-50%) translateX(${rightX}px)`;
    centerImg.style.transform = `translateY(-50%) scale(1.05)`; // subtle zoom
  } else {
    // scroll up: merge side images behind center
    leftImg.style.opacity = '0';
    rightImg.style.opacity = '0';
    leftImg.style.transform = 'translateY(-50%) translateX(0)';
    rightImg.style.transform = 'translateY(-50%) translateX(0)';
    centerImg.style.transform = 'translateY(-50%) scale(1)';
  }
}

// initialize positions
leftImg.style.transform = 'translateY(-50%) translateX(0)';
rightImg.style.transform = 'translateY(-50%) translateX(0)';

window.addEventListener('scroll', updateGallery);
window.addEventListener('resize', updateGallery);
</script> -->

<!-- <script>
const leftImg = document.getElementById('leftImg');
const rightImg = document.getElementById('rightImg');
const centerImg = document.getElementById('centerImg');

function updateGallery() {
  const gallery = document.getElementById('gallery');
  const rect = gallery.getBoundingClientRect();
  const windowHeight = window.innerHeight;

  // Trigger when gallery is in center of viewport
  const inView = rect.top < windowHeight * 0.7 && rect.bottom > windowHeight * 0.3;

  if (inView) {
    // scroll down: slide side images out from behind center
    leftImg.style.opacity = '1';
    rightImg.style.opacity = '1';

    const leftX = - (centerImg.offsetWidth / 2 + leftImg.offsetWidth / 2 + 30);
    const rightX = centerImg.offsetWidth / 2 + rightImg.offsetWidth / 2 + 30;

    leftImg.style.transform = `translateY(-50%) translateX(${leftX}px)`;
    rightImg.style.transform = `translateY(-50%) translateX(${rightX}px)`;
    centerImg.style.transform = `translateY(-50%) scale(1.05)`;

    // Show titles
    leftImg.classList.add('active');
    rightImg.classList.add('active');
    centerImg.classList.add('active');

  } else {
    // scroll up: merge side images behind center
    leftImg.style.opacity = '0';
    rightImg.style.opacity = '0';
    leftImg.style.transform = 'translateY(-50%) translateX(0)';
    rightImg.style.transform = 'translateY(-50%) translateX(0)';
    centerImg.style.transform = 'translateY(-50%) scale(1)';

    // Hide titles
    leftImg.classList.remove('active');
    rightImg.classList.remove('active');
    centerImg.classList.remove('active');
  }
}

leftImg.style.transform = 'translateY(-50%) translateX(0)';
rightImg.style.transform = 'translateY(-50%) translateX(0)';

window.addEventListener('scroll', updateGallery);
window.addEventListener('resize', updateGallery);
</script> -->


<script>
  const leftImg = document.getElementById('leftImg');
  const rightImg = document.getElementById('rightImg');
  const videoCard = document.getElementById('centerVideo');
  const galleryWrap = document.querySelector('.gallery-wrap');

  let ticking = false;

  function updateGallery() {
    const rect = galleryWrap.getBoundingClientRect();
    const startOffset = window.innerHeight * 0.45; // start after 40% visible
    const endOffset = window.innerHeight * 0.9; // finish smoothly

    let progress = (startOffset - rect.top) / (endOffset - startOffset);
    progress = Math.min(Math.max(progress, 0), 1);

    // ultra-smooth easing
    const eased = progress * progress * (3 - 2 * progress);

    // side image fade + move
    const fade = 1 - eased * 2.5;
    leftImg.style.opacity = fade;
    rightImg.style.opacity = fade;
    leftImg.style.transform = `translateX(${-250 * eased}px)`;
    rightImg.style.transform = `translateX(${250 * eased}px)`;

    // video expand
    const newWidth = 600 + (window.innerWidth - 600) * eased;
    const newHeight = 460 + (window.innerHeight - 460) * eased;
    const newRadius = 30 - 30 * eased;
    const shadow = 0.15 * (1 - eased);

    videoCard.style.width = `${newWidth}px`;
    videoCard.style.height = `${newHeight}px`;
    videoCard.style.borderRadius = `${newRadius}px`;
    videoCard.style.boxShadow = `0 8px 20px rgba(0,0,0,${shadow})`;
  }

  function onScroll() {
    if (!ticking) {
      requestAnimationFrame(() => {
        updateGallery();
        ticking = false;
      });
      ticking = true;
    }
  }

  window.addEventListener('scroll', onScroll);
</script>

<script>
  const header = document.querySelector("header");

  window.addEventListener("scroll", () => {
    if (window.scrollY > 80) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });
</script>





<script>
  const tabBtns = document.querySelectorAll(".tab-btn");
  const tabContents = document.querySelectorAll(".tab-content");

  tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      tabBtns.forEach((b) => b.classList.remove("active"));
      tabContents.forEach((t) => t.classList.remove("active"));
      btn.classList.add("active");
      document.getElementById(btn.dataset.tab).classList.add("active");
    });
  });
</script>


<script>
  window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    header.classList.toggle('sticky', window.scrollY > 50);
  });
</script>





<script>
  // Select all text containers
  const textContainers = document.querySelectorAll('.text-container');

  // Loop through each text container
  textContainers.forEach(textContainer => {
    // Apply SplitText to split into words and characters
    const splitText = new SplitText(textContainer, {
      type: "words,chars"
    });
    const chars = splitText.chars; // Array of individual characters
    const words = splitText.words; // Array of words (useful for spacing corrections)

    // Ensure proper word breaks with wrapping CSS if needed
    textContainer.style.wordWrap = "break-word";

    // Create a ScrollTrigger animation
    gsap.from(chars, {
      duration: 1.1,
      opacity: 0,
      y: 50,
      stagger: 0.02,
      ease: "power2.out",
      scrollTrigger: {
        trigger: textContainer, // The element that triggers the animation
        start: "top bottom", // Trigger the animation when the top of the container reaches the bottom of the viewport
        end: "bottom top", // End the animation when the bottom of the container reaches the top of the viewport
        once: true, // This ensures the animation runs only once
        markers: false // Set to true if you want to see the start/end points for debugging
      }
    });
  });
</script>






<div class="spacer"></div>



<!-- counter -->





<!-- floor tab -->


<script>
  document.querySelectorAll(".floor-tab").forEach(tab => {
    tab.addEventListener("click", function() {

      // REMOVE ACTIVE FROM ALL BUTTONS
      document.querySelectorAll(".floor-tab").forEach(btn => {
        btn.classList.remove("active");
      });

      // REMOVE ACTIVE FROM ALL CONTENT
      document.querySelectorAll(".floor-panel").forEach(panel => {
        panel.classList.remove("active");
      });

      // ADD ACTIVE TO CLICKED BUTTON
      this.classList.add("active");

      // SHOW RELATED CONTENT
      const target = this.getAttribute("data-tab");
      document.getElementById(target).classList.add("active");
    });
  });
</script>


<!-- gallery -->


<script>
  const gallery = document.getElementById("gallery");
  const cols = document.querySelectorAll(".gallery-col");

  console.log("JS Loaded", cols.length); // 👈 MUST show 4

  window.addEventListener("scroll", () => {
    const sectionTop = gallery.offsetTop;
    const scrollY = window.scrollY;

    const progress = Math.max(0, scrollY - sectionTop);

    cols[0].style.transform = `translateY(${-progress * 0.2}px)`;
    cols[1].style.transform = `translateY(${-progress * 0.1}px)`;
    cols[2].style.transform = `translateY(${-progress * 0.2}px)`;
    cols[3].style.transform = `translateY(${-progress * 0.1}px)`;
  });
</script>



<script>
  // Gallery column smooth scroll animation
  function initGalleryScroll() {
    const gallerySection = document.querySelector('[data-framer-name="Section - Gallery"]');
    const imageColumns = document.querySelector('[data-framer-name="Image Columns"]');
    const columns = document.querySelectorAll('[data-framer-name^="Column"]');

    if (!gallerySection || !imageColumns) return;

    let isScrolling = false;

    // Set initial positions
    columns.forEach((col, index) => {
      col.style.transform = `translateY(0px)`;
    });

    // Scroll event listener
    window.addEventListener('scroll', () => {
      if (isScrolling) return;

      isScrolling = true;

      requestAnimationFrame(() => {
        const rect = gallerySection.getBoundingClientRect();
        const viewportHeight = window.innerHeight;

        // Check if section is in viewport
        if (rect.top < viewportHeight && rect.bottom > 0) {
          const scrollProgress = 1 - (rect.bottom / (viewportHeight + rect.height));
          const maxScroll = 500; // Maximum scroll distance

          // Apply different scroll speeds to each column for parallax effect
          columns.forEach((col, index) => {
            let speed = 1;
            if (index % 2 === 0) {
              speed = 1.5; // Even columns scroll faster
            } else {
              speed = 1; // Odd columns scroll slower
            }

            const translateY = -scrollProgress * maxScroll * speed;
            col.style.transform = `translateY(${translateY}px)`;
            col.style.transition = 'transform 0.1s ease-out';
          });
        }

        isScrolling = false;
      });
    });

    // Initialize on load
    window.addEventListener('load', initGalleryScroll);
  }

  // Call the function
  initGalleryScroll();
</script>



<!-- <script>
  // Simple Gallery Scroll - Fixed Version
  document.addEventListener('DOMContentLoaded', function() {
    const gallerySection = document.querySelector('.smooth-gallery-section');
    const columns = document.querySelectorAll('.gallery-column');
    const galleryWrapper = document.querySelector('.gallery-columns-wrapper');

    if (!gallerySection || columns.length === 0) return;

    // Calculate section height based on column content
    function calculateSectionHeight() {
      const firstColumn = columns[0];
      if (!firstColumn) return;

      // Get total height of images in column
      const images = firstColumn.querySelectorAll('.gallery-image');
      let columnHeight = 0;

      images.forEach(img => {
        columnHeight += img.offsetHeight + 15; // 15px gap
      });

      // Get viewport height
      const viewportHeight = window.innerHeight;

      // Set section height: column height + viewport height
      gallerySection.style.minHeight = (columnHeight + viewportHeight * 0.5) + 'px';

      // Set wrapper height for smooth scrolling
      if (galleryWrapper) {
        galleryWrapper.style.height = (columnHeight + viewportHeight) + 'px';
      }
    }

    // Update columns position on scroll
    function updateColumnsPosition() {
      const galleryRect = gallerySection.getBoundingClientRect();
      const viewportHeight = window.innerHeight;

      // Calculate scroll progress
      let progress = 0;

      if (galleryRect.top < 0 && galleryRect.bottom > viewportHeight) {
        // When section is in viewport
        const scrollDistance = Math.abs(galleryRect.top);
        const totalScrollDistance = galleryRect.height - viewportHeight;
        progress = scrollDistance / totalScrollDistance;
      } else if (galleryRect.top >= 0) {
        // Section not yet reached
        progress = 0;
      } else {
        // Section passed
        progress = 1;
      }

      // Smooth the progress
      progress = Math.max(0, Math.min(1, progress));

      // Apply to each column with different speeds
      columns.forEach((column, index) => {
        const columnImages = column.querySelectorAll('.gallery-image');
        let columnHeight = 0;

        columnImages.forEach(img => {
          columnHeight += img.offsetHeight + 15;
        });

        // Calculate how much to move
        const maxMove = columnHeight - viewportHeight;

        // Different speeds for parallax
        const speeds = [0.8, 0.6, 0.9, 0.7];
        const speed = speeds[index] || 0.75;

        const moveAmount = -progress * maxMove * speed;

        // Apply the movement
        column.style.transform = `translateY(${moveAmount}px)`;
        column.style.transition = 'transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
      });
    }

    // Throttle function for performance
    function throttle(func, limit) {
      let inThrottle;
      return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
          func.apply(context, args);
          inThrottle = true;
          setTimeout(() => inThrottle = false, limit);
        }
      }
    }

    // Initialize
    calculateSectionHeight();
    updateColumnsPosition();

    // Add event listeners with throttle
    const throttledUpdate = throttle(updateColumnsPosition, 16); // ~60fps

    window.addEventListener('scroll', throttledUpdate);
    window.addEventListener('resize', function() {
      calculateSectionHeight();
      updateColumnsPosition();
    });

    // Button click handler
    const galleryBtn = document.querySelector('.gallery-button');
    if (galleryBtn) {
      galleryBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Add ripple effect
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
          this.style.transform = '';
          window.location.href = this.getAttribute('href');
        }, 200);
      });
    }

    // Add image loading animation
    const images = document.querySelectorAll('.gallery-image img');
    images.forEach(img => {
      img.addEventListener('load', function() {
        this.parentElement.style.opacity = '1';
      });
      img.parentElement.style.opacity = '0';
      img.parentElement.style.transition = 'opacity 0.5s ease';
    });
  });
</script> -->


<script>
  // SIMPLE SCROLL FIX
  document.addEventListener("DOMContentLoaded", function() {
    const gallery = document.querySelector(".gallery-container");
    const columns = document.querySelectorAll(".image-column");
    const scrollContent = document.getElementById("scrollContent");

    if (!gallery || !columns.length) return;

    // Set proper heights
    function setupHeights() {
      const firstCard = document.querySelector(".image-card");
      if (!firstCard) return;

      const cardHeight = firstCard.offsetHeight;
      const gap = 20;
      const cardsPerColumn = 5;

      // Calculate total column height
      const columnHeight =
        cardHeight * cardsPerColumn + gap * (cardsPerColumn - 1);

      // Set gallery height
      gallery.style.height = window.innerHeight + columnHeight + "px";

      // Set scroll content height
      if (scrollContent) {
        scrollContent.style.height =
          window.innerHeight + columnHeight + "px";
      }
    }

    // Handle scrolling
    function onScroll() {
      const rect = gallery.getBoundingClientRect();
      const vh = window.innerHeight;

      let progress = 0;
      if (rect.top < 0 && rect.bottom > vh) {
        progress = Math.abs(rect.top) / (rect.height - vh);
      }

      progress = Math.max(0, Math.min(1, progress));

      columns.forEach((col, i) => {
        const cards = col.querySelectorAll(".image-card");
        if (cards.length === 0) return;

        const cardHeight = cards[0].offsetHeight;
        const gap = 20;
        const totalHeight =
          cardHeight * cards.length + gap * (cards.length - 1);
        const maxScroll = totalHeight - vh;

        const speeds = [0.8, 0.6, 0.9, 0.7];
        const translateY = -progress * maxScroll * (speeds[i] || 0.75);

        col.style.transform = `translateY(${translateY}px)`;
        col.style.transition = "transform 0.2s ease";
      });
    }

    // Initialize
    setupHeights();
    onScroll();

    // Events
    window.addEventListener("scroll", onScroll);
    window.addEventListener("resize", function() {
      setupHeights();
      onScroll();
    });

    console.log("Gallery ready - entire section will scroll");
  });
</script>



<!-- <script>
  // SIMPLE AND SMOOTH GALLERY SCROLL
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Gallery script loaded');

    const gallery = document.querySelector('.gallery-main');
    const columns = document.querySelectorAll('.single-column');
    const columnsBox = document.getElementById('columnsBox');

    if (!gallery || columns.length === 0) {
      console.log('No gallery found');
      return;
    }

    // Set proper heights
    function setupGallery() {
      // Get image card height
      const card = document.querySelector('.image-card');
      if (!card) return;

      const cardHeight = card.offsetHeight;
      const gap = 20;
      const cardsPerColumn = 5;

      // Calculate total column height
      const columnHeight = (cardHeight * cardsPerColumn) + (gap * (cardsPerColumn - 1));

      // Get viewport height
      const vh = window.innerHeight;

      // Set gallery height = viewport + column height
      gallery.style.height = (vh + columnHeight) + 'px';

      // Set columns box height
      if (columnsBox) {
        columnsBox.style.height = (vh + columnHeight) + 'px';
      }

      console.log('Gallery setup complete', {
        cardHeight: cardHeight,
        columnHeight: columnHeight,
        galleryHeight: gallery.style.height
      });
    }

    // Smooth scroll function
    function updateScroll() {
      const galleryRect = gallery.getBoundingClientRect();
      const vh = window.innerHeight;

      // Calculate scroll progress (0 to 1)
      let progress = 0;

      if (galleryRect.top < 0 && galleryRect.bottom > vh) {
        // Gallery is in viewport
        const scrollDistance = Math.abs(galleryRect.top);
        const totalScrollDistance = galleryRect.height - vh;
        progress = scrollDistance / totalScrollDistance;
      } else if (galleryRect.top >= 0) {
        // Gallery not yet reached
        progress = 0;
      } else {
        // Gallery passed
        progress = 1;
      }

      // Clamp between 0 and 1
      progress = Math.max(0, Math.min(1, progress));

      // Apply easing for smoothness
      progress = easeInOutCubic(progress);

      // Update each column
      columns.forEach((column, index) => {
        // Get column items
        const cards = column.querySelectorAll('.image-card');
        if (cards.length === 0) return;

        // Calculate column height
        const cardHeight = cards[0].offsetHeight;
        const gap = 20;
        const columnHeight = (cardHeight * cards.length) + (gap * (cards.length - 1));

        // Calculate max scroll
        const maxScroll = columnHeight - vh;

        // Different speeds for parallax
        const speeds = [0.8, 0.6, 0.9, 0.7];
        const speed = speeds[index] || 0.75;

        // Calculate translateY
        const translateY = -progress * maxScroll * speed;

        // Apply transform
        column.style.transform = `translateY(${translateY}px)`;
        column.style.transition = 'transform 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
      });
    }

    // Easing function
    function easeInOutCubic(t) {
      return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    // Initialize
    setupGallery();
    updateScroll();

    // Add event listeners
    window.addEventListener('scroll', updateScroll);
    window.addEventListener('resize', function() {
      setupGallery();
      updateScroll();
    });

    // Button click
    const galleryBtn = document.querySelector('.gallery-btn');
    if (galleryBtn) {
      galleryBtn.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Gallery button clicked!');
      });
    }

    // Ensure images load
    const images = document.querySelectorAll('.image-card img');
    images.forEach(img => {
      img.onload = function() {
        console.log('Image loaded:', this.src);
        this.parentElement.style.opacity = '1';
      };
      img.onerror = function() {
        console.log('Image failed:', this.src);
        this.parentElement.innerHTML = '<div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #666;">Image</div>';
      };
      img.parentElement.style.opacity = '0.8';
      img.parentElement.style.transition = 'opacity 0.3s ease';
    });

    console.log('Gallery ready to scroll!');
  });

  // Backup function if images don't load
  window.addEventListener('load', function() {
    setTimeout(function() {
      const images = document.querySelectorAll('.image-card img');
      let loaded = 0;
      let total = images.length;

      images.forEach(img => {
        if (img.complete && img.naturalHeight !== 0) {
          loaded++;
        }
      });

      console.log(`Images loaded: ${loaded}/${total}`);

      if (loaded < total) {
        console.log('Some images failed to load');
      }
    }, 1000);
  });
</script> -->







<script>
  // SIMPLE AND SMOOTH GALLERY SCROLL
  document.addEventListener("DOMContentLoaded", function() {
    console.log("Gallery script loaded");

    const gallery = document.querySelector(".gallery-main");
    const columns = document.querySelectorAll(".single-column");
    const columnsBox = document.getElementById("columnsBox");

    if (!gallery || columns.length === 0) {
      console.log("No gallery found");
      return;
    }

    // Set proper heights
    function setupGallery() {
      // Get image card height
      const card = document.querySelector(".image-card");
      if (!card) return;

      const cardHeight = card.offsetHeight;
      const gap = 20;
      const cardsPerColumn = 5;

      // Calculate total column height
      const columnHeight =
        cardHeight * cardsPerColumn + gap * (cardsPerColumn - 1);

      // Get viewport height
      const vh = window.innerHeight;

      // Set gallery height = viewport + column height
      gallery.style.height = vh + columnHeight + "px";

      // Set columns box height
      if (columnsBox) {
        columnsBox.style.height = vh + columnHeight + "px";
      }

      console.log("Gallery setup complete", {
        cardHeight: cardHeight,
        columnHeight: columnHeight,
        galleryHeight: gallery.style.height,
      });
    }

    // Smooth scroll function
    function updateScroll() {
      const galleryRect = gallery.getBoundingClientRect();
      const vh = window.innerHeight;

      // Calculate scroll progress (0 to 1)
      let progress = 0;

      if (galleryRect.top < 0 && galleryRect.bottom > vh) {
        // Gallery is in viewport
        const scrollDistance = Math.abs(galleryRect.top);
        const totalScrollDistance = galleryRect.height - vh;
        progress = scrollDistance / totalScrollDistance;
      } else if (galleryRect.top >= 0) {
        // Gallery not yet reached
        progress = 0;
      } else {
        // Gallery passed
        progress = 1;
      }

      // Clamp between 0 and 1
      progress = Math.max(0, Math.min(1, progress));

      // Apply easing for smoothness
      progress = easeInOutCubic(progress);

      // Update each column
      columns.forEach((column, index) => {
        // Get column items
        const cards = column.querySelectorAll(".image-card");
        if (cards.length === 0) return;

        // Calculate column height
        const cardHeight = cards[0].offsetHeight;
        const gap = 20;
        const columnHeight =
          cardHeight * cards.length + gap * (cards.length - 1);

        // Calculate max scroll
        const maxScroll = columnHeight - vh;

        // Different speeds for parallax
        const speeds = [0.8, 0.6, 0.9, 0.7];
        const speed = speeds[index] || 0.75;

        // Calculate translateY
        const translateY = -progress * maxScroll * speed;

        // Apply transform
        column.style.transform = `translateY(${translateY}px)`;
        // column.style.transition =
        //   "transform 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94)";
      });
    }

    // Easing function
    function easeInOutCubic(t) {
      return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    // Initialize
    setupGallery();
    updateScroll();

    // Add event listeners
    let ticking = false;
    window.addEventListener("scroll", function() {
      if (!ticking) {
        requestAnimationFrame(function() {
          updateScroll();
          ticking = false;
        });
        ticking = true;
      }
    });


    // window.addEventListener("scroll", updateScroll);
    window.addEventListener("resize", function() {
      setupGallery();
      updateScroll();
    });

    // Button click
    const galleryBtn = document.querySelector(".gallery-btn");
    if (galleryBtn) {
      galleryBtn.addEventListener("click", function(e) {
        e.preventDefault();
        alert("Gallery button clicked!");
      });
    }

    // Ensure images load
    const images = document.querySelectorAll(".image-card img");
    images.forEach((img) => {
      img.onload = function() {
        console.log("Image loaded:", this.src);
        this.parentElement.style.opacity = "1";
      };
      img.onerror = function() {
        console.log("Image failed:", this.src);
        this.parentElement.innerHTML =
          '<div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #666;">Image</div>';
      };
      // img.parentElement.style.opacity = "0.8";
      // img.parentElement.style.transition = "opacity 0.3s ease";
    });

    console.log("Gallery ready to scroll!");
  });

  // Backup function if images don't load
  window.addEventListener("load", function() {
    setTimeout(function() {
      const images = document.querySelectorAll(".image-card img");
      let loaded = 0;
      let total = images.length;

      images.forEach((img) => {
        if (img.complete && img.naturalHeight !== 0) {
          loaded++;
        }
      });

      console.log(`Images loaded: ${loaded}/${total}`);

      if (loaded < total) {
        console.log("Some images failed to load");
      }
    }, 1000);
  });
</script>



<script>
  $(document).ready(function() {
    $(".clients-carousel").owlCarousel({
      loop: true,
      margin: 25,
      autoplay: true,
      autoplayTimeout: 2000,
      autoplayHoverPause: true,
      dots: false,
      nav: false,
      responsive: {
        0: {
          items: 1
        },
        768: {
          items: 2
        },
        1000: {
          items: 1
        }
      }
    });
  });
</script>



<!-- <script>
  // SIMPLE AND SMOOTH GALLERY SCROLL
  document.addEventListener("DOMContentLoaded", function() {
    console.log("Gallery script loaded");

    const gallery = document.querySelector(".gallery-main");
    const columns = document.querySelectorAll(".single-column");
    const columnsBox = document.getElementById("columnsBox");

    if (!gallery || columns.length === 0) {
      console.log("No gallery found");
      return;
    }

    // Set proper heights
    function setupGallery() {
      // Get image card height
      const card = document.querySelector(".image-card");
      if (!card) return;

      const cardHeight = card.offsetHeight;
      const gap = 20;
      const cardsPerColumn = 5;

      // Calculate total column height
      const columnHeight =
        cardHeight * cardsPerColumn + gap * (cardsPerColumn - 1);

      // Get viewport height
      const vh = window.innerHeight;

      // Set gallery height = viewport + column height
      gallery.style.height = vh + columnHeight + "px";

      // Set columns box height
      if (columnsBox) {
        columnsBox.style.height = vh + columnHeight + "px";
      }

      console.log("Gallery setup complete", {
        cardHeight: cardHeight,
        columnHeight: columnHeight,
        galleryHeight: gallery.style.height,
      });
    }

    // Smooth scroll function
    function updateScroll() {
      const galleryRect = gallery.getBoundingClientRect();
      const vh = window.innerHeight;

      // Calculate scroll progress (0 to 1)
      let progress = 0;

      if (galleryRect.top < 0 && galleryRect.bottom > vh) {
        // Gallery is in viewport
        const scrollDistance = Math.abs(galleryRect.top);
        const totalScrollDistance = galleryRect.height - vh;
        progress = scrollDistance / totalScrollDistance;
      } else if (galleryRect.top >= 0) {
        // Gallery not yet reached
        progress = 0;
      } else {
        // Gallery passed
        progress = 1;
      }

      // Clamp between 0 and 1
      progress = Math.max(0, Math.min(1, progress));

      // Apply easing for smoothness
      progress = easeInOutCubic(progress);

      // Update each column
      columns.forEach((column, index) => {
        // Get column items
        const cards = column.querySelectorAll(".image-card");
        if (cards.length === 0) return;

        // Calculate column height
        const cardHeight = cards[0].offsetHeight;
        const gap = 20;
        const columnHeight =
          cardHeight * cards.length + gap * (cards.length - 1);

        // Calculate max scroll
        const maxScroll = columnHeight - vh;

        // Different speeds for parallax
        const speeds = [0.8, 0.6, 0.9, 0.7];
        const speed = speeds[index] || 0.75;

        // Calculate translateY
        const translateY = -progress * maxScroll * speed;

        // Apply transform
        column.style.transform = `translateY(${translateY}px)`;
        column.style.transition =
          "transform 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94)";
      });
    }

    // Easing function
    function easeInOutCubic(t) {
      return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    // Initialize
    setupGallery();
    updateScroll();

    // Add event listeners
    window.addEventListener("scroll", updateScroll);
    window.addEventListener("resize", function() {
      setupGallery();
      updateScroll();
    });

    // Button click
    const galleryBtn = document.querySelector(".gallery-btn");
    if (galleryBtn) {
      galleryBtn.addEventListener("click", function(e) {
        e.preventDefault();
        alert("Gallery button clicked!");
      });
    }

    // Ensure images load
    const images = document.querySelectorAll(".image-card img");
    images.forEach((img) => {
      img.onload = function() {
        console.log("Image loaded:", this.src);
        this.parentElement.style.opacity = "1";
      };
      img.onerror = function() {
        console.log("Image failed:", this.src);
        this.parentElement.innerHTML =
          '<div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #666;">Image</div>';
      };
      // img.parentElement.style.opacity = "0.8";
      // img.parentElement.style.transition = "opacity 0.3s ease";
    });

    console.log("Gallery ready to scroll!");
  });

  // Backup function if images don't load
  window.addEventListener("load", function() {
    setTimeout(function() {
      const images = document.querySelectorAll(".image-card img");
      let loaded = 0;
      let total = images.length;

      images.forEach((img) => {
        if (img.complete && img.naturalHeight !== 0) {
          loaded++;
        }
      });

      console.log(`Images loaded: ${loaded}/${total}`);

      if (loaded < total) {
        console.log("Some images failed to load");
      }
    }, 1000);
  });
</script> -->


<script>
  function openTab(index) {
    let tabs = document.querySelectorAll('.tab');
    let contents = document.querySelectorAll('.content');

    tabs.forEach(t => t.classList.remove('active'));
    contents.forEach(c => c.classList.remove('active'));

    tabs[index].classList.add('active');
    contents[index].classList.add('active');
  }
</script>
<script>
  document.querySelectorAll('.scroll-link').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault(); // Prevent default jump

      // Get target section
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        // Scroll so the section is at top
        const topOffset = 50; // if you have fixed header, set like 70
        const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
        window.scrollTo({
          top: elementPosition - topOffset,
          behavior: 'smooth'
        });
      }

      // Close offcanvas
      const offcanvasEl = document.getElementById('offcanvasNavbar');
      const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
      if (bsOffcanvas) {
        bsOffcanvas.hide();
      }
    });
  });
</script>

<!-- <script>
  document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('.navbar-light .navbar-nav .nav-link');
    const sections = document.querySelectorAll('section[id]');
    const topOffset = 80;
    let isScrolling = false;

    // Smooth scroll + active class
    links.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          const targetPos = target.offsetTop - topOffset;
          isScrolling = true;
          window.scrollTo({
            top: targetPos,
            behavior: 'smooth'
          });

          setTimeout(() => {
            isScrolling = false;
            updateActiveLink();
          }, 500);
        }

        // Immediate active class
        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');

        // Close offcanvas if mobile
        const offcanvasEl = document.getElementById('offcanvasNavbar');
        if (offcanvasEl) {
          const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
          if (bsOffcanvas) bsOffcanvas.hide();
        }
      });
    });

    // Scroll spy
    function updateActiveLink() {
      if (isScrolling) return;
      const scrollPos = window.scrollY + topOffset + 1;
      let currentId = sections[0].id;

      sections.forEach(section => {
        if (scrollPos >= section.offsetTop) currentId = section.id;
      });

      links.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + currentId) link.classList.add('active');
      });
    }

    window.addEventListener('scroll', updateActiveLink);
    window.addEventListener('resize', updateActiveLink);
    updateActiveLink();
  });
</script> -->


<!-- <script>
  document.querySelectorAll('.scroll-link').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault(); // Prevent default jump

      // Get target section
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        // Scroll so the section is at top
        const topOffset = 50; // if you have fixed header, set like 70
        const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
        window.scrollTo({
          top: elementPosition - topOffset,
          behavior: 'smooth'
        });
      }

      // Close offcanvas
      const offcanvasEl = document.getElementById('offcanvasNavbar');
      const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
      if (bsOffcanvas) {
        bsOffcanvas.hide();
      }
    });
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('.scroll-link');
    const sections = document.querySelectorAll('section[id]'); // sections must have IDs

    function removeActive() {
      links.forEach(link => link.classList.remove('active'));
    }

    // Click event for active class
    links.forEach(link => {
      link.addEventListener('click', function() {
        removeActive();
        this.classList.add('active');
      });
    });

    // Scroll event for dynamic active class
    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop - 80; // offset for fixed header
        if (window.scrollY >= sectionTop) {
          current = section.getAttribute('id');
        }
      });

      links.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) {
          link.classList.add('active');
        }
      });
    });
  });
</script> -->


<!-- <script>
  document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('.scroll-link');
    const sections = document.querySelectorAll('section[id]'); // sections must have IDs
    const topOffset = 80; // adjust if you have a fixed header

    // Remove active class from all links
    function removeActive() {
      links.forEach(link => link.classList.remove('active'));
    }

    // Click event: smooth scroll + active class + close offcanvas
    links.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default jump

        // Smooth scroll
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
          window.scrollTo({
            top: elementPosition - topOffset,
            behavior: 'smooth'
          });
        }

        // Set active class
        removeActive();
        this.classList.add('active');

        // Close offcanvas (mobile menu)
        const offcanvasEl = document.getElementById('offcanvasNavbar');
        if (offcanvasEl) {
          const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
          if (bsOffcanvas) bsOffcanvas.hide();
        }
      });
    });

    // Scroll event: dynamically highlight active link
    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop - topOffset;
        if (window.scrollY >= sectionTop) {
          current = section.getAttribute('id');
        }
      });

      links.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) {
          link.classList.add('active');
        }
      });
    });
  });
</script> -->

<!-- 
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('.scroll-link');
    const sections = document.querySelectorAll('section[id]');
    const topOffset = 80; // adjust for your fixed header

    // Smooth scroll + active class + close offcanvas
    links.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();

        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
          window.scrollTo({
            top: elementPosition - topOffset,
            behavior: 'smooth'
          });
        }

        links.forEach(l => l.classList.remove('active'));
        this.classList.add('active');

        const offcanvasEl = document.getElementById('offcanvasNavbar');
        if (offcanvasEl) {
          const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
          if (bsOffcanvas) bsOffcanvas.hide();
        }
      });
    });

    // Scroll spy
    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop - topOffset;
        const sectionHeight = section.offsetHeight;
        if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
          current = section.getAttribute('id');
        }
      });

      links.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) {
          link.classList.add('active');
        }
      });
    });

    // Trigger scroll on load
    window.dispatchEvent(new Event('scroll'));
  });
</script> -->



<script>
  const counters = document.querySelectorAll('.counter');
  let started = false;

  function runCounter() {
    counters.forEach(counter => {
      const target = +counter.getAttribute('data-target');
      let count = 0;
      const speed = 200; // lower = faster

      const updateCount = () => {
        const increment = Math.ceil(target / speed);
        count += increment;

        if (count < target) {
          counter.innerText = count;
          requestAnimationFrame(updateCount);
        } else {
          counter.innerText = target + '+';
        }
      };

      updateCount();
    });
  }

  // Run counter when visible
  window.addEventListener('scroll', () => {
    const section = document.querySelector('.about-highlight');
    const sectionTop = section.getBoundingClientRect().top;
    const screenHeight = window.innerHeight;

    if (sectionTop < screenHeight - 100 && !started) {
      runCounter();
      started = true;
    }
  });
</script>





</body>

</html>
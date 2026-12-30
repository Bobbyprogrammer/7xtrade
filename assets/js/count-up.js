document.addEventListener("DOMContentLoaded", function () {
        const counters = document.querySelectorAll(".count-up");
        const options = {
          threshold: 0.6,
        };

        const animateCount = (el) => {
          const target = +el.getAttribute("data-target");
          let count = 0;
          const duration = 2000;
          const step = Math.ceil(target / (duration / 16)); // ~60fps

          const updateCount = () => {
            count += step;
            if (count >= target) {
              el.textContent = target;
            } else {
              el.textContent = count;
              requestAnimationFrame(updateCount);
            }
          };

          updateCount();
        };

        const observer = new IntersectionObserver((entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateCount(entry.target);
              obs.unobserve(entry.target); // animate only once
            }
          });
        }, options);

        counters.forEach((counter) => {
          observer.observe(counter);
        });
      });
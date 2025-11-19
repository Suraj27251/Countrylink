// Initialize tsParticles with a gentle fallback check
window.addEventListener('load', function () {
  const cfg = {
    background: { color: { value: "transparent" } },
    particles: {
      number: { value: 100, density: { enable: true, area: 800 } },
      color: { value: ["#f4a442"] }, // particle color
      shape: { type: "circle" },
      opacity: { value: 0.6 },
      size: { value: { min: 1, max: 3 } },
      move: {
        enable: true,
        speed: 1.5,
        direction: "none",
        outModes: { default: "bounce" }
      },
      links: {
        enable: true,
        distance: 130,
        color: "#ffffff",
        opacity: 0.2,
        width: 1
      }
    },
    interactivity: {
      events: {
        onHover: { enable: true, mode: "repulse" },
        resize: true
      },
      modes: {
        repulse: { distance: 120, duration: 0.4 }
      }
    },
    detectRetina: true
  };

  if (window.tsParticles && typeof tsParticles.load === 'function') {
    tsParticles.load("tsparticles", cfg);
  } else if (window.tsparticles && typeof tsparticles.load === 'function') {
    // alternate global name
    tsparticles.load("tsparticles", cfg);
  } else {
    console.warn('tsParticles library not found. Make sure the CDN script is loaded before this file.');
  }
});

// Simple search handler for the track page
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('trackSearchForm');
  var input = document.getElementById('trackSearchInput');
  var result = document.getElementById('trackSearchResult');

  if (form && input && result) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var q = input.value.trim();
      if (!q) {
        result.textContent = 'Please enter a search term.';
        return;
      }
      result.textContent = 'Searching for "' + q + '" ...';
      // Placeholder: simulate async search
      setTimeout(function () {
        result.textContent = 'No live search yet — this is a demo. Try "plans" or "Vishrantwadi".';
      }, 900);
    });
  }
});

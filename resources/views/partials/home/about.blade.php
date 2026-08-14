<section id="about" style="padding: 100px 0; background: var(--bg-white); position: relative; overflow: hidden;">
  <!-- Subtle background pattern -->
  <div style="position: absolute; top: 0; right: 0; width: 40%; height: 100%; background: radial-gradient(circle at 70% 30%, var(--primary-50) 0%, transparent 60%); pointer-events: none;"></div>

  <div class="container" style="position: relative; z-index: 1;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;" class="about-grid">
      <!-- Left: Image -->
      <div style="position: relative;" class="about-image">
        <img src="{{ asset('images/hospital-interior.png') }}" alt="GIMS Hospital" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow-xl);" />
        
        <!-- Experience badge -->
        <div style="position: absolute; bottom: -20px; right: -20px; width: 130px; height: 130px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; box-shadow: var(--shadow-primary);">
          <div style="font-size: 36px; font-weight: 900; line-height: 1;">10+</div>
          <div style="font-size: 11px; font-weight: 600; opacity: 0.9;">Years of</div>
          <div style="font-size: 11px; font-weight: 600; opacity: 0.9;">Excellence</div>
        </div>
      </div>

      <!-- Right: Content -->
      <div>
        <div class="section-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 2L12 22M2 12L22 12" />
          </svg>
          About GIMS Hospital
        </div>

        <h2 class="section-title">
          A Premier Healthcare <span style="color: var(--primary);">Destination</span> in Indore
        </h2>

        <p style="font-size: 16px; color: var(--text-secondary); line-height: 1.8; margin-bottom: 20px;">
          Greater Indore Multispeciality Hospital is a premier healthcare
          destination, combining world-class medical expertise with
          personalized patient care. We offer emergency care, critical care,
          advanced surgeries, maternity, orthopaedics, and diagnostics under
          one roof.
        </p>

        <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.8; margin-bottom: 32px; padding-left: 16px; border-left: 3px solid var(--secondary);">
          <strong style="color: var(--text);">Our Mission:</strong> To
          deliver advanced, ethical and compassionate healthcare with a focus
          on patient safety, clinical excellence and complete wellbeing.
        </p>

        <div style="display: flex; gap: 16px; flex-wrap: wrap;">
          <a href="#departments" class="btn btn-primary">
            Our Departments
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
          </a>
          <a href="#doctors" class="btn btn-outline">
            Meet Our Doctors
          </a>
        </div>
      </div>
    </div>

    <!-- Stats Row -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 80px;" class="stats-grid">
      <div style="text-align: center; padding: 32px 20px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); transition: var(--transition);"
           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
        <div style="font-size: 28px; margin-bottom: 8px;">🏥</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--primary); line-height: 1.1;">
          <span class="animated-counter" data-target="200">0</span>+
        </div>
        <div style="font-size: 14px; font-weight: 500; color: var(--text-secondary); margin-top: 4px;">Patient Beds</div>
      </div>

      <div style="text-align: center; padding: 32px 20px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); transition: var(--transition);"
           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
        <div style="font-size: 28px; margin-bottom: 8px;">👨‍⚕️</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--primary); line-height: 1.1;">
          <span class="animated-counter" data-target="50">0</span>+
        </div>
        <div style="font-size: 14px; font-weight: 500; color: var(--text-secondary); margin-top: 4px;">Expert Doctors</div>
      </div>

      <div style="text-align: center; padding: 32px 20px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); transition: var(--transition);"
           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
        <div style="font-size: 28px; margin-bottom: 8px;">🔬</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--primary); line-height: 1.1;">
          <span class="animated-counter" data-target="8">0</span>
        </div>
        <div style="font-size: 14px; font-weight: 500; color: var(--text-secondary); margin-top: 4px;">Specialities</div>
      </div>

      <div style="text-align: center; padding: 32px 20px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); transition: var(--transition);"
           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
        <div style="font-size: 28px; margin-bottom: 8px;">❤️</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--primary); line-height: 1.1;">
          <span class="animated-counter" data-target="15000">0</span>+
        </div>
        <div style="font-size: 14px; font-weight: 500; color: var(--text-secondary); margin-top: 4px;">Patients Treated</div>
      </div>
    </div>
  </div>

  <style>
    @media (max-width: 968px) {
      .about-grid { grid-template-columns: 1fr !important; gap: 40px !important; }
      .about-image { order: 2; }
    }
    @media (max-width: 640px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.animated-counter');
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    const duration = 2000;
                    const startTime = performance.now();

                    const updateCounter = (currentTime) => {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        entry.target.innerText = Math.floor(eased * target);

                        if (progress < 1) {
                            requestAnimationFrame(updateCounter);
                        }
                    };

                    requestAnimationFrame(updateCounter);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach(counter => observer.observe(counter));
    });
  </script>
</section>

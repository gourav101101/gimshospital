@extends('layouts.app')

@section('title', 'Gallery - GIMS Hospital')
@section('meta_description', 'Explore GIMS Hospital\'s world-class facilities, modern infrastructure, and compassionate care environment through our photo gallery.')

@section('content')
  <!-- Hero Banner -->
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="separator">/</span>
        <span style="color: white;">Gallery</span>
      </div>
      <h1>
        Our <span style="color: var(--primary-light);">Gallery</span>
      </h1>
      <p>
        Take a virtual tour of GIMS Hospital — explore our state-of-the-art facilities, modern infrastructure, and the compassionate care environment we've built for our patients.
      </p>
    </div>
  </section>

  <!-- Gallery Section -->
  <section style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 48px;">
        <div class="section-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <polyline points="21 15 16 10 5 21" />
          </svg>
          Photo Gallery
        </div>
        <h2 class="section-title" style="margin-bottom: 12px;">
          A Glimpse Inside <span style="color: var(--primary);">GIMS Hospital</span>
        </h2>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 16px;">
          Discover our world-class medical facilities and patient-centric environment.
        </p>
      </div>

      @if($images->count())
        <div id="gallery-grid" style="
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 20px;
        ">
          @foreach($images as $index => $img)
            <div class="gallery-item" style="
              border-radius: var(--radius-lg);
              overflow: hidden;
              cursor: pointer;
              position: relative;
              background: white;
              box-shadow: var(--shadow-sm);
              transition: var(--transition);
            " onclick="openLightbox({{ $index }})">
              <div style="
                position: relative;
                padding-bottom: 75%;
                overflow: hidden;
              ">
                <img
                  src="{{ asset($img->image) }}"
                  alt="{{ $img->caption ?: 'GIMS Hospital Gallery' }}"
                  loading="lazy"
                  style="
                    position: absolute;
                    top: 0; left: 0;
                    width: 100%; height: 100%;
                    object-fit: cover;
                    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                  "
                />
                <!-- Hover Overlay -->
                <div style="
                  position: absolute;
                  inset: 0;
                  background: linear-gradient(180deg, transparent 40%, rgba(7, 22, 39, 0.7) 100%);
                  opacity: 0;
                  transition: opacity 0.3s ease;
                  display: flex;
                  align-items: flex-end;
                  padding: 20px;
                " class="gallery-overlay">
                  @if($img->caption)
                    <span style="color: white; font-size: 14px; font-weight: 600;">{{ $img->caption }}</span>
                  @endif
                  <div style="
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                  ">
                    <div style="
                      width: 48px; height: 48px;
                      background: rgba(255,255,255,0.2);
                      backdrop-filter: blur(8px);
                      border-radius: 50%;
                      display: flex;
                      align-items: center;
                      justify-content: center;
                      border: 1px solid rgba(255,255,255,0.3);
                    ">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        <line x1="11" y1="8" x2="11" y2="14" />
                        <line x1="8" y1="11" x2="14" y2="11" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
              @if($img->caption)
                <div style="padding: 14px 16px;">
                  <p style="font-size: 14px; font-weight: 500; color: var(--text); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $img->caption }}</p>
                </div>
              @endif
            </div>
          @endforeach
        </div>
      @else
        <div style="text-align: center; padding: 80px 20px; background: white; border-radius: var(--radius-lg); border: 2px dashed var(--border);">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--text-light)" stroke-width="1.5" style="margin-bottom: 16px;">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <polyline points="21 15 16 10 5 21" />
          </svg>
          <p style="color: var(--text-secondary); font-size: 16px;">Our gallery is being updated. Please check back soon!</p>
        </div>
      @endif
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div id="lightbox" style="
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(7, 22, 39, 0.95);
    backdrop-filter: blur(12px);
    align-items: center;
    justify-content: center;
  ">
    <!-- Close Button -->
    <button onclick="closeLightbox()" style="
      position: absolute;
      top: 20px; right: 20px;
      width: 44px; height: 44px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 50%;
      color: white;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
      z-index: 10;
    " onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 6L6 18M6 6l12 12" />
      </svg>
    </button>

    <!-- Prev Button -->
    <button id="lb-prev" onclick="navigateLightbox(-1)" style="
      position: absolute;
      left: 20px; top: 50%;
      transform: translateY(-50%);
      width: 48px; height: 48px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 50%;
      color: white;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
      z-index: 10;
    " onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="15 18 9 12 15 6" />
      </svg>
    </button>

    <!-- Next Button -->
    <button id="lb-next" onclick="navigateLightbox(1)" style="
      position: absolute;
      right: 20px; top: 50%;
      transform: translateY(-50%);
      width: 48px; height: 48px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 50%;
      color: white;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
      z-index: 10;
    " onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="9 18 15 12 9 6" />
      </svg>
    </button>

    <!-- Image Container -->
    <div style="max-width: 90vw; max-height: 80vh; display: flex; flex-direction: column; align-items: center;">
      <img id="lb-img" src="" alt="" style="
        max-width: 90vw;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 8px;
        opacity: 0;
        transition: opacity 0.3s ease;
      " />
      <p id="lb-caption" style="
        color: rgba(255,255,255,0.85);
        font-size: 15px;
        font-weight: 500;
        margin-top: 16px;
        text-align: center;
      "></p>
      <p id="lb-counter" style="
        color: rgba(255,255,255,0.5);
        font-size: 13px;
        margin-top: 4px;
      "></p>
    </div>
  </div>

  <style>
    .gallery-item:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-lg) !important;
    }
    .gallery-item:hover img {
      transform: scale(1.08);
    }
    .gallery-item:hover .gallery-overlay {
      opacity: 1 !important;
    }

    @media (max-width: 968px) {
      #gallery-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 16px !important;
      }
    }
    @media (max-width: 600px) {
      #gallery-grid {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
      }
    }
  </style>

  <script>
    const galleryImages = @json($images->map(fn($img) => ['src' => asset($img->image), 'caption' => $img->caption])->values());
    let currentIndex = 0;

    function openLightbox(index) {
      currentIndex = index;
      const lightbox = document.getElementById('lightbox');
      lightbox.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      updateLightboxImage();
    }

    function closeLightbox() {
      document.getElementById('lightbox').style.display = 'none';
      document.body.style.overflow = '';
    }

    function navigateLightbox(direction) {
      currentIndex = (currentIndex + direction + galleryImages.length) % galleryImages.length;
      updateLightboxImage();
    }

    function updateLightboxImage() {
      const img = document.getElementById('lb-img');
      const caption = document.getElementById('lb-caption');
      const counter = document.getElementById('lb-counter');

      img.style.opacity = '0';
      setTimeout(() => {
        img.src = galleryImages[currentIndex].src;
        img.alt = galleryImages[currentIndex].caption || 'Gallery image';
        caption.textContent = galleryImages[currentIndex].caption || '';
        counter.textContent = (currentIndex + 1) + ' / ' + galleryImages.length;
        img.onload = () => { img.style.opacity = '1'; };
      }, 150);
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
      const lightbox = document.getElementById('lightbox');
      if (lightbox.style.display !== 'flex') return;

      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') navigateLightbox(-1);
      if (e.key === 'ArrowRight') navigateLightbox(1);
    });

    // Click outside image to close
    document.getElementById('lightbox').addEventListener('click', (e) => {
      if (e.target.id === 'lightbox') closeLightbox();
    });
  </script>
@endsection

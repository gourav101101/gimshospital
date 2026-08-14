@extends('layouts.app')

@section('title', 'About Us - GIMS Hospital')

@section('content')
  <!-- Hero Banner -->
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="separator">/</span>
        <span style="color: white;">About Us</span>
      </div>
      <h1>
        About <span style="color: var(--primary-light);">GIMS Hospital</span>
      </h1>
      <p>
        Greater Indore Multispeciality Hospital — a premier healthcare destination combining world-class medical expertise with compassionate patient care since 2015.
      </p>
    </div>
  </section>

  <!-- ── Our Story ── -->
  <section style="padding: 100px 0; background: var(--bg-white);">
    <div class="container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;" class="about-story-grid">
        <div>
          <div class="section-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2L12 22M2 12L22 12" />
            </svg>
            Our Story
          </div>
          <h2 class="section-title">
            A Decade of <span style="color: var(--primary);">Healing</span> & Hope
          </h2>
          <p style="font-size: 16px; color: var(--text-secondary); line-height: 1.8; margin-bottom: 20px;">
            Founded in 2015, Greater Indore Multispeciality Hospital (GIMS) was established with a singular vision — to bring world-class healthcare to the heart of Indore. What started as a 50-bed facility has now grown into a 200+ bed multispeciality hospital trusted by thousands of families.
          </p>
          <p style="font-size: 16px; color: var(--text-secondary); line-height: 1.8; margin-bottom: 32px;">
            Under the umbrella of Avark Healthcare Pvt. Ltd., GIMS has invested in state-of-the-art medical technology, recruited top specialists from across India, and built a culture of compassionate care that puts patients and their families first.
          </p>
          <div style="display: flex; gap: 16px; flex-wrap: wrap;">
            <a href="{{ url('/appointment') }}" class="btn btn-primary">
              Book Appointment
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </a>
            <a href="{{ url('/contact') }}" class="btn btn-outline">
              Contact Us
            </a>
          </div>
        </div>
        <div style="position: relative;">
          <img
            src="{{ asset('images/hospital-interior.png') }}"
            alt="GIMS Hospital – Advanced Medical Technology"
            style="width: 100%; border-radius: 20px; box-shadow: var(--shadow-xl);"
          />
          <div style="position: absolute; bottom: -20px; right: -20px; width: 130px; height: 130px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; box-shadow: var(--shadow-primary);">
            <div style="font-size: 36px; font-weight: 900; line-height: 1;">10+</div>
            <div style="font-size: 11px; font-weight: 600; opacity: 0.9;">Years of</div>
            <div style="font-size: 11px; font-weight: 600; opacity: 0.9;">Excellence</div>
          </div>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 968px) {
        .about-story-grid { grid-template-columns: 1fr !important; gap: 40px !important; }
      }
    </style>
  </section>

  <!-- ── Mission & Vision ── -->
  <section id="mission" style="padding: 100px 0; background: var(--bg-light);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="section-badge" style="margin: 0 auto 16px;">Our Purpose</div>
        <h2 class="section-title">
          Mission & <span style="color: var(--primary);">Vision</span>
        </h2>
      </div>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px; max-width: 900px; margin: 0 auto;" class="mission-grid">
        <div style="padding: 40px; background: white; border-radius: var(--radius-xl); border: 1px solid var(--border-light); position: relative; overflow: hidden;">
          <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, var(--primary), var(--primary-light));"></div>
          <div style="width: 60px; height: 60px; border-radius: 16px; background: var(--primary-50); display: flex; align-items: center; justify-content: center; color: var(--primary); margin-bottom: 20px;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="12" r="10" /><circle cx="12" cy="12" r="6" /><circle cx="12" cy="12" r="2" />
            </svg>
          </div>
          <h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Our Mission</h3>
          <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.7;">
            To deliver advanced, ethical and compassionate healthcare with a focus on patient safety, clinical excellence and complete wellbeing — accessible to every family in the region.
          </p>
        </div>
        <div style="padding: 40px; background: white; border-radius: var(--radius-xl); border: 1px solid var(--border-light); position: relative; overflow: hidden;">
          <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, var(--primary-light), var(--accent));"></div>
          <div style="width: 60px; height: 60px; border-radius: 16px; background: rgba(30, 136, 229, 0.08); display: flex; align-items: center; justify-content: center; color: var(--primary-light); margin-bottom: 20px;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z" /><circle cx="12" cy="12" r="3" />
            </svg>
          </div>
          <h3 style="font-size: 22px; font-weight: 700; margin-bottom: 12px;">Our Vision</h3>
          <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.7;">
            To be the most trusted and preferred multispeciality hospital in Central India, recognized for clinical innovation, patient-centric care and outstanding health outcomes.
          </p>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 640px) {
        .mission-grid { grid-template-columns: 1fr !important; }
      }
    </style>
  </section>

  <!-- ── Core Values ── -->
  <section style="padding: 100px 0; background: var(--bg-white);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="section-badge" style="margin: 0 auto 16px;">What We Stand For</div>
        <h2 class="section-title">
          Our Core <span style="color: var(--primary);">Values</span>
        </h2>
      </div>
      <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;" class="values-grid">
        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 20px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
            </svg>
          </div>
          <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Compassion</h3>
          <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6; margin: 0;">Every patient is treated with empathy, dignity and respect as we focus on their complete wellbeing.</p>
        </div>
        
        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 20px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
            </svg>
          </div>
          <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Excellence</h3>
          <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6; margin: 0;">We pursue the highest standards in medical care, continuously advancing our protocols and outcomes.</p>
        </div>

        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 20px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="12" r="10" />
              <path d="M12 16v-4M12 8h.01" />
            </svg>
          </div>
          <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Integrity</h3>
          <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6; margin: 0;">Ethical practices, transparency, and honest communication form the foundation of our healthcare delivery.</p>
        </div>

        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 20px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
          </div>
          <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Teamwork</h3>
          <p style="font-size: 14px; color: var(--text-secondary); line-height: 1.6; margin: 0;">Our multidisciplinary teams collaborate to deliver comprehensive, coordinated patient care.</p>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 1024px) { .values-grid { grid-template-columns: repeat(2, 1fr) !important; } }
      @media (max-width: 640px) { .values-grid { grid-template-columns: 1fr !important; } }
    </style>
  </section>

  <!-- ── Stats ── -->
  <section style="padding: 80px 0; background: var(--primary); color: white;">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;" class="about-stats-grid">
        <div style="text-align: center; padding: 20px;">
          <div style="font-size: 28px; margin-bottom: 8px;">🏥</div>
          <div style="font-size: 42px; font-weight: 800; color: var(--accent); line-height: 1.1;">
            <span class="animated-counter" data-target="200">0</span>+
          </div>
          <div style="font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); margin-top: 4px;">
            Patient Beds
          </div>
        </div>
        <div style="text-align: center; padding: 20px;">
          <div style="font-size: 28px; margin-bottom: 8px;">👨‍⚕️</div>
          <div style="font-size: 42px; font-weight: 800; color: var(--accent); line-height: 1.1;">
            <span class="animated-counter" data-target="50">0</span>+
          </div>
          <div style="font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); margin-top: 4px;">
            Expert Doctors
          </div>
        </div>
        <div style="text-align: center; padding: 20px;">
          <div style="font-size: 28px; margin-bottom: 8px;">🔬</div>
          <div style="font-size: 42px; font-weight: 800; color: var(--accent); line-height: 1.1;">
            <span class="animated-counter" data-target="8">0</span>
          </div>
          <div style="font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); margin-top: 4px;">
            Specialities
          </div>
        </div>
        <div style="text-align: center; padding: 20px;">
          <div style="font-size: 28px; margin-bottom: 8px;">❤️</div>
          <div style="font-size: 42px; font-weight: 800; color: var(--accent); line-height: 1.1;">
            <span class="animated-counter" data-target="15000">0</span>+
          </div>
          <div style="font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.8); margin-top: 4px;">
            Patients Treated
          </div>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 640px) { .about-stats-grid { grid-template-columns: repeat(2, 1fr) !important; } }
    </style>
  </section>

  <!-- ── Leadership ── -->
  <section id="leadership" style="padding: 100px 0; background: var(--bg-white);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="section-badge" style="margin: 0 auto 16px;">Leadership</div>
        <h2 class="section-title">
          Our <span style="color: var(--primary);">Leadership</span> Team
        </h2>
        <p class="section-subtitle" style="margin: 0 auto;">
          Experienced professionals guiding GIMS towards excellence in healthcare.
        </p>
      </div>
      <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;" class="leaders-grid">
        <div class="card" style="overflow: hidden; opacity: 1;">
          <div style="height: 200px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; color: white;">
              AM
            </div>
          </div>
          <div style="padding: 24px; text-align: center;">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 4px;">Dr. Arun Mehta</h3>
            <p style="font-size: 14px; color: var(--primary); font-weight: 600; margin-bottom: 8px;">Managing Director & Chief Surgeon</p>
            <div style="display: inline-block; background: var(--bg-light); padding: 4px 12px; border-radius: 12px; font-size: 12px; color: var(--text-secondary); font-weight: 500;">
              25+ Years Experience
            </div>
          </div>
        </div>
        <div class="card" style="overflow: hidden; opacity: 1;">
          <div style="height: 200px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; color: white;">
              KJ
            </div>
          </div>
          <div style="padding: 24px; text-align: center;">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 4px;">Dr. Kavita Joshi</h3>
            <p style="font-size: 14px; color: var(--primary); font-weight: 600; margin-bottom: 8px;">Medical Director</p>
            <div style="display: inline-block; background: var(--bg-light); padding: 4px 12px; border-radius: 12px; font-size: 12px; color: var(--text-secondary); font-weight: 500;">
              20+ Years Experience
            </div>
          </div>
        </div>
        <div class="card" style="overflow: hidden; opacity: 1;">
          <div style="height: 200px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; color: white;">
              RG
            </div>
          </div>
          <div style="padding: 24px; text-align: center;">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 4px;">Mr. Rajendra Gupta</h3>
            <p style="font-size: 14px; color: var(--primary); font-weight: 600; margin-bottom: 8px;">CEO & Hospital Administrator</p>
            <div style="display: inline-block; background: var(--bg-light); padding: 4px 12px; border-radius: 12px; font-size: 12px; color: var(--text-secondary); font-weight: 500;">
              18+ Years Experience
            </div>
          </div>
        </div>
        <div class="card" style="overflow: hidden; opacity: 1;">
          <div style="height: 200px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; color: white;">
              SV
            </div>
          </div>
          <div style="padding: 24px; text-align: center;">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 4px;">Dr. Sanjay Verma</h3>
            <p style="font-size: 14px; color: var(--primary); font-weight: 600; margin-bottom: 8px;">Head of Clinical Operations</p>
            <div style="display: inline-block; background: var(--bg-light); padding: 4px 12px; border-radius: 12px; font-size: 12px; color: var(--text-secondary); font-weight: 500;">
              15+ Years Experience
            </div>
          </div>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 1024px) { .leaders-grid { grid-template-columns: repeat(2, 1fr) !important; } }
      @media (max-width: 640px) { .leaders-grid { grid-template-columns: 1fr !important; } }
    </style>
  </section>

  <!-- ── Awards & Accreditations ── -->
  <section id="awards" style="padding: 100px 0; background: var(--bg-light);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="section-badge" style="margin: 0 auto 16px;">Recognition</div>
        <h2 class="section-title">
          Awards & <span style="color: var(--primary);">Accreditations</span>
        </h2>
      </div>
      <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;" class="awards-grid">
        <!-- Award 1 -->
        <div style="padding: 32px 24px; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-light)); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="8" r="7" /><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" />
            </svg>
          </div>
          <div style="font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 8px;">2020</div>
          <h3 style="font-size: 17px; font-weight: 700; margin-bottom: 8px; line-height: 1.3;">NABH Accreditation</h3>
          <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin: 0;">National Accreditation Board for Hospitals & Healthcare Providers</p>
        </div>
        <!-- Award 2 -->
        <div style="padding: 32px 24px; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-light)); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="8" r="7" /><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" />
            </svg>
          </div>
          <div style="font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 8px;">2022</div>
          <h3 style="font-size: 17px; font-weight: 700; margin-bottom: 8px; line-height: 1.3;">Best Multispeciality Hospital</h3>
          <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin: 0;">Indore Healthcare Excellence Awards</p>
        </div>
        <!-- Award 3 -->
        <div style="padding: 32px 24px; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-light)); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="8" r="7" /><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" />
            </svg>
          </div>
          <div style="font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 8px;">2023</div>
          <h3 style="font-size: 17px; font-weight: 700; margin-bottom: 8px; line-height: 1.3;">Green Hospital Certification</h3>
          <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin: 0;">Environmentally sustainable healthcare practices</p>
        </div>
        <!-- Award 4 -->
        <div style="padding: 32px 24px; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-light)); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="8" r="7" /><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" />
            </svg>
          </div>
          <div style="font-size: 13px; font-weight: 600; color: var(--primary); margin-bottom: 8px;">2024</div>
          <h3 style="font-size: 17px; font-weight: 700; margin-bottom: 8px; line-height: 1.3;">Patient Safety Excellence</h3>
          <p style="font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin: 0;">State Medical Council Recognition</p>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 1024px) { .awards-grid { grid-template-columns: repeat(2, 1fr) !important; } }
      @media (max-width: 640px) { .awards-grid { grid-template-columns: 1fr !important; } }
    </style>
  </section>

  <!-- ── Gallery ── -->
  <section id="gallery" style="padding: 100px 0; background: var(--bg-white);">
    <div class="container">
      <div style="text-align: center; margin-bottom: 60px;">
        <div class="section-badge" style="margin: 0 auto 16px;">Our Campus</div>
        <h2 class="section-title">
          Hospital <span style="color: var(--primary);">Gallery</span>
        </h2>
      </div>
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;" class="gallery-grid">
        <div style="border-radius: var(--radius-lg); overflow: hidden; position: relative; cursor: pointer; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-xl)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <img src="{{ asset('images/hospital-hero.png') }}" alt="Hospital Exterior" style="width: 100%; height: 280px; object-fit: cover; display: block;" />
          <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); padding: 40px 20px 20px; color: white; font-size: 16px; font-weight: 600;">
            Hospital Exterior
          </div>
        </div>
        <div style="border-radius: var(--radius-lg); overflow: hidden; position: relative; cursor: pointer; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-xl)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <img src="{{ asset('images/hospital-interior.png') }}" alt="Hospital Interior" style="width: 100%; height: 280px; object-fit: cover; display: block;" />
          <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); padding: 40px 20px 20px; color: white; font-size: 16px; font-weight: 600;">
            Hospital Interior
          </div>
        </div>
        <div style="border-radius: var(--radius-lg); overflow: hidden; position: relative; cursor: pointer; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='var(--shadow-xl)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <img src="{{ asset('images/doctors-team.png') }}" alt="Our Medical Team" style="width: 100%; height: 280px; object-fit: cover; display: block;" />
          <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); padding: 40px 20px 20px; color: white; font-size: 16px; font-weight: 600;">
            Our Medical Team
          </div>
        </div>
      </div>
    </div>
    <style>
      @media (max-width: 640px) { .gallery-grid { grid-template-columns: 1fr !important; } }
    </style>
  </section>

  <!-- ── CTA ── -->
  <section style="padding: 80px 0; background: var(--dark); color: white; text-align: center;">
    <div class="container">
      <h2 style="font-size: clamp(28px, 4vw, 40px); font-weight: 800; color: white; margin-bottom: 16px;">
        Ready to Experience <span style="color: var(--accent);">World-Class</span> Healthcare?
      </h2>
      <p style="font-size: 17px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 32px; line-height: 1.7;">
        Book your appointment today and let our team of expert specialists take care of you.
      </p>
      <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ url('/appointment') }}" class="btn btn-primary btn-lg" style="background: white; color: var(--primary); border-color: white;">
          Book Appointment
        </a>
        <a href="{{ url('/contact') }}" class="btn btn-white btn-lg">
          Contact Us
        </a>
      </div>
    </div>
  </section>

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
@endsection

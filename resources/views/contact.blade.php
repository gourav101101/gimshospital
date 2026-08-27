@extends('layouts.app')

@section('title', 'Contact Us - GIMS Hospital')

@section('content')
  <!-- Hero Banner -->
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <span class="separator">/</span>
        <span style="color: white;">Contact Us</span>
      </div>
      <h1>
        Get In <span style="color: var(--primary-light);">Touch</span>
      </h1>
      <p>
        Have questions or need assistance? We're here to help. Reach out through any of the channels below.
      </p>
    </div>
  </section>

  <!-- ── Contact Cards ── -->
  <section style="padding: 80px 0; background: var(--bg-white);">
    <div class="container">
      <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 80px;" class="contact-cards-grid">
        <!-- Call Us -->
        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(10, 110, 124, 0.12); display: flex; align-items: center; justify-content: center; color: var(--primary); margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
          </div>
          <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 8px;">Call Us</h3>
          <div style="font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 4px;">+91 731 000 0000</div>
          <div style="font-size: 13px; color: var(--text-light);">+91 731 111 1111</div>
        </div>

        <!-- Email Us -->
        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(232, 137, 47, 0.12); display: flex; align-items: center; justify-content: center; color: var(--accent); margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="4" width="20" height="16" rx="2" /><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
            </svg>
          </div>
          <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 8px;">Email Us</h3>
          <div style="font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 4px;">info@gimshospital.com</div>
          <div style="font-size: 13px; color: var(--text-light);">appointment@gimshospital.com</div>
        </div>

        <!-- Visit Us -->
        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(46, 204, 113, 0.12); display: flex; align-items: center; justify-content: center; color: #2ECC71; margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" />
            </svg>
          </div>
          <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 8px;">Visit Us</h3>
          <div style="font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 4px;">GIMS Hospital, Pigdamber</div>
          <div style="font-size: 13px; color: var(--text-light);">Indore, Madhya Pradesh 452001</div>
        </div>

        <!-- Working Hours -->
        <div style="padding: 32px 24px; background: var(--bg-light); border-radius: var(--radius-lg); border: 1px solid var(--border-light); text-align: center; transition: var(--transition);"
             onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-md)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
          <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(231, 76, 60, 0.12); display: flex; align-items: center; justify-content: center; color: #E74C3C; margin: 0 auto 16px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" />
            </svg>
          </div>
          <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 8px;">Working Hours</h3>
          <div style="font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 4px;">OPD: Mon–Sat, 9AM – 5PM</div>
          <div style="font-size: 13px; color: var(--text-light);">Emergency: 24/7 Open</div>
        </div>
      </div>

      <!-- ── Form + Map ── -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: flex-start;" class="contact-main-grid">
        <!-- Contact Form -->
        <div style="background: white; border-radius: var(--radius-xl); padding: 48px; box-shadow: var(--shadow-lg); border: 1px solid var(--border-light);" id="contact-form-container">
          <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 8px;">Send Us a Message</h3>
          <p style="font-size: 15px; color: var(--text-secondary); margin-bottom: 32px;">Fill out the form and our team will get back to you promptly.</p>
          @if ($errors->any())
            <div style="padding: 12px 14px; background: #fff1f2; color: #b91c1c; border-radius: 8px; font-size: 14px; margin-bottom: 16px;">Please check your details and submit again.</div>
          @endif
          <form id="contact-form" method="post" action="{{ route('contact.store') }}" style="display: {{ session('contact_success') ? 'none' : 'flex' }}; flex-direction: column; gap: 20px;">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;" class="contact-form-row">
              <div>
                <label class="form-label">Full Name *</label>
                <input name="name" type="text" class="form-input" placeholder="Your name" value="{{ old('name') }}" required />
              </div>
              <div>
                <label class="form-label">Email *</label>
                <input name="email" type="email" class="form-input" placeholder="you@example.com" value="{{ old('email') }}" required />
              </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;" class="contact-form-row">
              <div>
                <label class="form-label">Phone</label>
                <input name="phone" type="tel" class="form-input" placeholder="10-digit mobile number" value="{{ old('phone') }}" minlength="10" maxlength="10" pattern="[0-9]{10}" title="Please enter exactly 10 digits" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
              </div>
              <div>
                <label class="form-label">Subject *</label>
                <select name="subject" class="form-input" required>
                  <option value="" disabled selected>Select subject</option>
                  <option value="general">General Inquiry</option>
                  <option value="appointment">Appointment Related</option>
                  <option value="billing">Billing & Insurance</option>
                  <option value="careers">Careers</option>
                  <option value="other">Other</option>
                </select>
              </div>
            </div>
            <div>
              <label class="form-label">Message *</label>
              <textarea name="message" class="form-input" placeholder="How can we help you?" rows="5" required>{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="22" y1="2" x2="11" y2="13" /><polygon points="22 2 15 22 11 13 2 9 22 2" />
              </svg>
              Send Message
            </button>
          </form>

          <div id="contact-success" style="display: {{ session('contact_success') ? 'block' : 'none' }}; text-align: center; padding: 40px 0;">
            <div style="width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg, #2ECC71, #27AE60); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                <path d="M20 6L9 17l-5-5" />
              </svg>
            </div>
            <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 12px; display: block;">Message Sent!</h3>
            <p style="font-size: 15px; color: var(--text-secondary); margin-bottom: 24px; display: block;">
              We've received your message and will respond within 24 hours.
            </p>

            @if(session('wa_enquiry'))
              @php
                $wq = session('wa_enquiry');
                $wqLines = [];
                $wqLines[] = urlencode("*New Patient Enquiry*");
                $wqLines[] = urlencode("━━━━━━━━━━━━━━━━━━━━");
                $wqLines[] = urlencode("*Name:* " . ($wq['name'] ?? '-'));
                $wqLines[] = urlencode("*Email:* " . ($wq['email'] ?? '-'));
                $wqLines[] = ($wq['phone'] ?? null) ? urlencode("*Phone:* " . $wq['phone']) : null;
                $wqLines[] = urlencode("*Subject:* " . ucfirst($wq['subject'] ?? '-'));
                $wqLines[] = urlencode("━━━━━━━━━━━━━━━━━━━━");
                $wqLines[] = urlencode("*Message:*");
                $wqLines[] = urlencode($wq['message'] ?? '-');
                $wqLines[] = urlencode("━━━━━━━━━━━━━━━━━━━━");
                $wqLines[] = urlencode("*Source:* GIMS Hospital Website");
                $wqLines[] = urlencode("*Submitted:* " . now()->format('d M Y, h:i A'));
                $wqUrl = "https://wa.me/919827787080?text=" . implode('%0A', array_filter($wqLines));
              @endphp
              <a href="{{ $wqUrl }}" target="_blank" rel="noopener noreferrer" id="wa-enquiry-btn" data-waurl="{{ $wqUrl }}" style="
                display: inline-flex; align-items: center; gap: 10px;
                background: #25D366; color: white; border: none; border-radius: 12px;
                padding: 14px 28px; font-size: 15px; font-weight: 700;
                text-decoration: none; margin-bottom: 16px;
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.35);
                transition: all 0.2s ease;
              " onmouseover="this.style.background='#1fb855'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(37,211,102,0.45)'" onmouseout="this.style.background='#25D366'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(37,211,102,0.35)'">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Send Details on WhatsApp
              </a>
              <script>
                document.addEventListener('DOMContentLoaded', function() {
                  var btn = document.getElementById('wa-enquiry-btn');
                  if (btn) { window.open(btn.getAttribute('data-waurl'), '_blank'); }
                });
              </script>
            @endif

            <button onclick="document.getElementById('contact-success').style.display = 'none'; document.getElementById('contact-form').style.display = 'flex'; document.querySelector('#contact-form-container h3').style.display = 'block'; document.querySelector('#contact-form-container p').style.display = 'block';" class="btn btn-outline">
              Send Another Message
            </button>
          </div>
        </div>

        <!-- Map + Emergency -->
        <div>
          <!-- Map -->
          <div style="border-radius: var(--radius-xl); overflow: hidden; box-shadow: var(--shadow-md); margin-bottom: 24px; border: 1px solid var(--border-light);">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3680.0!2d75.8!3d22.7!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zIndore!5e0!3m2!1sen!2sin!4v1600000000000!5m2!1sen!2sin"
              width="100%"
              height="350"
              style="border: 0; display: block;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="GIMS Hospital Location"
            ></iframe>
          </div>

          <!-- Emergency Block -->
          <div style="background: linear-gradient(135deg, #E74C3C, #C0392B); border-radius: var(--radius-xl); padding: 32px; color: white; display: flex; align-items: center; gap: 20px;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              <span class="emergency-dot" style="width: 20px; height: 20px; background: white; border-radius: 50%;"></span>
            </div>
            <div>
              <div style="font-size: 13px; font-weight: 600; opacity: 0.9; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                24/7 Emergency
              </div>
              <div style="font-size: 24px; font-weight: 800; margin-bottom: 4px;">+91 731 000 0000</div>
              <div style="font-size: 14px; opacity: 0.85;">
                Our emergency department is open round the clock with trauma care and rapid response teams.
              </div>
            </div>
          </div>

          <!-- Social Links -->
          <div style="background: white; border-radius: var(--radius-xl); padding: 32px; border: 1px solid var(--border-light); margin-top: 24px;">
            <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 16px;">Follow Us</h4>
            <div style="display: flex; gap: 12px;">
              <a href="#" title="Facebook" style="width: 44px; height: 44px; border-radius: 12px; background: #1877F212; display: flex; align-items: center; justify-content: center; color: #1877F2; text-decoration: none; font-size: 16px; font-weight: 700; transition: var(--transition);" onmouseover="this.style.background='#1877F2'; this.style.color='white';" onmouseout="this.style.background='#1877F212'; this.style.color='#1877F2';">f</a>
              <a href="#" title="Twitter" style="width: 44px; height: 44px; border-radius: 12px; background: #00000012; display: flex; align-items: center; justify-content: center; color: #000; text-decoration: none; font-size: 16px; font-weight: 700; transition: var(--transition);" onmouseover="this.style.background='#000'; this.style.color='white';" onmouseout="this.style.background='#00000012'; this.style.color='#000';">𝕏</a>
              <a href="#" title="Instagram" style="width: 44px; height: 44px; border-radius: 12px; background: #E4405F12; display: flex; align-items: center; justify-content: center; color: #E4405F; text-decoration: none; font-size: 16px; font-weight: 700; transition: var(--transition);" onmouseover="this.style.background='#E4405F'; this.style.color='white';" onmouseout="this.style.background='#E4405F12'; this.style.color='#E4405F';">◎</a>
              <a href="#" title="YouTube" style="width: 44px; height: 44px; border-radius: 12px; background: #FF000012; display: flex; align-items: center; justify-content: center; color: #FF0000; text-decoration: none; font-size: 16px; font-weight: 700; transition: var(--transition);" onmouseover="this.style.background='#FF0000'; this.style.color='white';" onmouseout="this.style.background='#FF000012'; this.style.color='#FF0000';">▶</a>
              <a href="#" title="LinkedIn" style="width: 44px; height: 44px; border-radius: 12px; background: #0A66C212; display: flex; align-items: center; justify-content: center; color: #0A66C2; text-decoration: none; font-size: 16px; font-weight: 700; transition: var(--transition);" onmouseover="this.style.background='#0A66C2'; this.style.color='white';" onmouseout="this.style.background='#0A66C212'; this.style.color='#0A66C2';">in</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <style>
      @media (max-width: 1024px) { .contact-cards-grid { grid-template-columns: repeat(2, 1fr) !important; } }
      @media (max-width: 968px) { .contact-main-grid { grid-template-columns: 1fr !important; } }
      @media (max-width: 640px) { 
        .contact-cards-grid { grid-template-columns: 1fr !important; }
        .contact-form-row { grid-template-columns: 1fr !important; }
      }
    </style>
  </section>

  <!-- ── Patient Feedback Section ── -->
  @if (false) {{-- Patient feedback retired; existing records are retained. --}}
  <section id="feedback" style="padding: 80px 0; background: var(--bg-light);">
    <div class="container">
      <div style="text-align: center; max-width: 600px; margin: 0 auto;">
        <div class="section-badge" style="margin: 0 auto 16px;">Your Voice Matters</div>
        <h2 class="section-title">
          Patient <span style="color: var(--primary);">Feedback</span>
        </h2>
        <p class="section-subtitle" style="margin: 0 auto 32px;">
          Your feedback helps us improve our services and provide better care.
        </p>
        <div style="background: white; border-radius: var(--radius-xl); padding: 40px; border: 1px solid var(--border-light); text-align: left;">
          <form onsubmit="event.preventDefault(); this.style.display='none'; document.getElementById('feedback-success').style.display='block';" style="display: flex; flex-direction: column; gap: 20px;">
            <div>
              <label class="form-label">Your Name</label>
              <input type="text" class="form-input" placeholder="Full name" />
            </div>
            <div>
              <label class="form-label">Department Visited</label>
              <input type="text" class="form-input" placeholder="e.g. Cardiology" />
            </div>
            <div>
              <label class="form-label">Rate Your Experience</label>
              <div style="display: flex; gap: 8px; margin-top: 4px;" id="star-rating">
                <button type="button" style="background: none; border: none; cursor: pointer; padding: 4px;" onclick="setRating(1)">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="var(--border)" stroke="var(--border)"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
                </button>
                <button type="button" style="background: none; border: none; cursor: pointer; padding: 4px;" onclick="setRating(2)">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="var(--border)" stroke="var(--border)"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
                </button>
                <button type="button" style="background: none; border: none; cursor: pointer; padding: 4px;" onclick="setRating(3)">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="var(--border)" stroke="var(--border)"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
                </button>
                <button type="button" style="background: none; border: none; cursor: pointer; padding: 4px;" onclick="setRating(4)">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="var(--border)" stroke="var(--border)"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
                </button>
                <button type="button" style="background: none; border: none; cursor: pointer; padding: 4px;" onclick="setRating(5)">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="var(--border)" stroke="var(--border)"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>
                </button>
              </div>
              <script>
                function setRating(rating) {
                  const buttons = document.querySelectorAll('#star-rating button svg');
                  buttons.forEach((svg, index) => {
                    if (index < rating) {
                      svg.setAttribute('fill', 'var(--accent)');
                      svg.setAttribute('stroke', 'var(--accent)');
                    } else {
                      svg.setAttribute('fill', 'var(--border)');
                      svg.setAttribute('stroke', 'var(--border)');
                    }
                  });
                }
              </script>
            </div>
            <div>
              <label class="form-label">Your Feedback</label>
              <textarea class="form-input" placeholder="Tell us about your experience..." rows="4"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="align-self: flex-start;">
              Submit Feedback
            </button>
          </form>
          <p id="feedback-success" style="display: none; color: var(--primary); font-weight: 600;">Thank you for your feedback. We appreciate you taking the time to help us improve.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Careers Teaser ── -->
  @endif
  <section id="careers" style="padding: 80px 0; background: var(--dark); color: white; text-align: center;">
    <div class="container">
      <div class="section-badge" style="margin: 0 auto 16px; background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: white;">Careers</div>
      <h2 style="font-size: clamp(28px, 4vw, 40px); font-weight: 800; color: white; margin-bottom: 16px;">
        Join Our <span style="color: var(--accent);">Growing Team</span>
      </h2>
      <p style="font-size: 17px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 32px; line-height: 1.7;">
        We're always looking for passionate healthcare professionals to join our team. Send your resume to <strong style="color: var(--accent);">careers@gimshospital.com</strong>
      </p>
      <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="mailto:careers@gimshospital.com" class="btn btn-primary btn-lg" style="background: white; color: var(--primary); border-color: white;">
          Email Your Resume
        </a>
        <a href="{{ url('/') }}" class="btn btn-white btn-lg">
          Learn More
        </a>
      </div>
    </div>
  </section>
@endsection

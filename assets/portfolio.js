/**
 * Portofolio Interactive Logic (Vanilla JavaScript)
 * - 3D Card Tilt Effect
 * - Interactive Project Filtering
 * - Lightbox Image Modal
 * - Floating AI Assistant
 * - Contact Form Handler
 */

document.addEventListener('DOMContentLoaded', () => {
  // Initialize Lucide Icons
  if (window.lucide) {
    window.lucide.createIcons();
  }

  // 1. 3D Tilt Card Effect
  const tiltCards = document.querySelectorAll('.tilt-card');
  tiltCards.forEach((card) => {
    let isHovered = false;

    card.addEventListener('mouseenter', () => {
      isHovered = true;
      card.style.transition = 'transform 0.1s ease-out, box-shadow 0.2s';
    });

    card.addEventListener('mousemove', (e) => {
      if (!isHovered) return;
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const cx = rect.width / 2;
      const cy = rect.height / 2;
      const dx = x - cx;
      const dy = y - cy;

      const maxRotate = 7;
      const rx = -(dy / cy) * maxRotate;
      const ry = (dx / cx) * maxRotate;

      card.style.transform = `perspective(1000px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
    });

    card.addEventListener('mouseleave', () => {
      isHovered = false;
      card.style.transition = 'transform 0.4s ease-out, box-shadow 0.2s';
      card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
    });
  });

  // 2. Project Tag Filtering
  const filterBtns = document.querySelectorAll('.filter-btn');
  const projectNodes = document.querySelectorAll('.project-card-wrapper');

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const selectedTag = btn.getAttribute('data-tag');

      // Update button active state
      filterBtns.forEach((b) => {
        b.style.background = 'transparent';
        b.style.color = 'var(--text-secondary)';
        b.style.borderColor = 'var(--glass-border)';
        b.style.boxShadow = 'none';
      });

      btn.style.background = 'var(--accent-cyan)';
      btn.style.color = 'var(--bg-primary)';
      btn.style.borderColor = 'var(--accent-cyan)';
      btn.style.boxShadow = '0 0 15px rgba(0, 255, 255, 0.3)';

      // Filter cards
      projectNodes.forEach((node) => {
        const tags = node.getAttribute('data-tags') || '';
        if (selectedTag === 'All' || tags.split(',').includes(selectedTag)) {
          node.style.display = 'block';
          setTimeout(() => {
            node.style.opacity = '1';
            node.style.transform = 'scale(1)';
          }, 10);
        } else {
          node.style.opacity = '0';
          node.style.transform = 'scale(0.95)';
          setTimeout(() => {
            node.style.display = 'none';
          }, 200);
        }
      });
    });
  });

  // 3. Lightbox Image Modal
  const lightboxModal = document.getElementById('lightboxModal');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxClose = document.getElementById('lightboxClose');
  const previewableImages = document.querySelectorAll('.previewable-image');

  function openLightbox(src) {
    if (!lightboxModal || !lightboxImg) return;
    lightboxImg.src = src;
    lightboxModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightboxModal) return;
    lightboxModal.classList.remove('active');
    document.body.style.overflow = '';
  }

  previewableImages.forEach((img) => {
    img.addEventListener('click', () => openLightbox(img.getAttribute('src')));
  });

  if (lightboxClose) {
    lightboxClose.addEventListener('click', (e) => {
      e.stopPropagation();
      closeLightbox();
    });
  }

  if (lightboxModal) {
    lightboxModal.addEventListener('click', (e) => {
      if (e.target === lightboxModal) {
        closeLightbox();
      }
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && lightboxModal && lightboxModal.classList.contains('active')) {
      closeLightbox();
    }
  });

  // 4. Floating AI FAQ Assistant
  const aiFab = document.getElementById('aiFab');
  const aiChatWindow = document.getElementById('aiChatWindow');
  const aiCloseBtn = document.getElementById('aiCloseBtn');
  const aiMessages = document.getElementById('aiMessages');
  const aiChatForm = document.getElementById('aiChatForm');
  const aiChatInput = document.getElementById('aiChatInput');
  const presetBtns = document.querySelectorAll('.preset-btn');

  const PRESETS = {
    skills: {
      question: "What are your main skills?",
      answer: "Faizul focuses on Frontend & Backend Web Development with expertise in Go, SQL, PHP, ReactJS, Modern CSS3 (Layouts, 3D Animations, Glassmorphism), and JavaScript (ES6+). He also has experience using Git, XAMPP, and modern web frameworks!"
    },
    projects: {
      question: "Show me your best projects!",
      answer: "Faizul's featured project currently is the Padel Management Application (Java Enterprise Web / Servlet & JSP). You can explore the details and source code links directly in the Projects section of this page!"
    },
    contact: {
      question: "How can I contact Faizul?",
      answer: "You can send a message through the contact form below, or send an email directly to faizulafwork@gmail.com. He is also open to networking via GitHub and LinkedIn!"
    },
    remote: {
      question: "Do you accept remote projects?",
      answer: "Yes! Faizul is accustomed to collaborative remote work. He prioritizes transparent communication and professional workflows using Git."
    }
  };

  function toggleAiChat() {
    if (!aiChatWindow) return;
    aiChatWindow.classList.toggle('open');
    if (aiChatWindow.classList.contains('open') && aiChatInput) {
      setTimeout(() => aiChatInput.focus(), 200);
    }
  }

  if (aiFab) aiFab.addEventListener('click', toggleAiChat);
  if (aiCloseBtn) aiCloseBtn.addEventListener('click', toggleAiChat);

  function appendMessage(sender, text) {
    if (!aiMessages) return;
    const msgDiv = document.createElement('div');
    msgDiv.style.display = 'flex';
    msgDiv.style.justifyContent = sender === 'user' ? 'flex-end' : 'flex-start';

    const bubble = document.createElement('div');
    bubble.style.maxWidth = '80%';
    bubble.style.padding = '0.65rem 0.9rem';
    bubble.style.borderRadius = '12px';
    bubble.style.fontSize = '0.85rem';
    bubble.style.lineHeight = '1.45';

    if (sender === 'user') {
      bubble.style.background = 'var(--accent-cyan)';
      bubble.style.border = '1px solid var(--accent-cyan)';
      bubble.style.color = '#ffffff';
    } else {
      bubble.style.background = 'var(--bg-secondary)';
      bubble.style.border = '1px solid var(--glass-border)';
      bubble.style.color = 'var(--text-primary)';
    }

    bubble.textContent = text;
    msgDiv.appendChild(bubble);
    aiMessages.appendChild(msgDiv);
    aiMessages.scrollTop = aiMessages.scrollHeight;
  }

  function showTypingIndicator() {
    if (!aiMessages) return null;
    const typingDiv = document.createElement('div');
    typingDiv.id = 'aiTypingIndicator';
    typingDiv.style.display = 'flex';
    typingDiv.style.justifyContent = 'flex-start';

    typingDiv.innerHTML = `
      <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); padding: 0.65rem 0.9rem; border-radius: 12px; display: flex; gap: 4px; align-items: center;">
        <span style="width: 6px; height: 6px; background-color: var(--text-muted); border-radius: 50%; display: inline-block; animation: pulseDot 1s infinite;"></span>
        <span style="width: 6px; height: 6px; background-color: var(--text-muted); border-radius: 50%; display: inline-block; animation: pulseDot 1s infinite 0.2s;"></span>
        <span style="width: 6px; height: 6px; background-color: var(--text-muted); border-radius: 50%; display: inline-block; animation: pulseDot 1s infinite 0.4s;"></span>
      </div>
    `;
    aiMessages.appendChild(typingDiv);
    aiMessages.scrollTop = aiMessages.scrollHeight;
    return typingDiv;
  }

  function removeTypingIndicator() {
    const indicator = document.getElementById('aiTypingIndicator');
    if (indicator) indicator.remove();
  }

  function handleAiResponse(userText) {
    const typing = showTypingIndicator();
    setTimeout(() => {
      removeTypingIndicator();
      let answer = "Halo! Silakan gunakan tombol pertanyaan cepat di atas untuk informasi instan mengenai portofolio, skill, dan kontak Faizul.";
      const lower = userText.toLowerCase();

      if (lower.includes('halo') || lower.includes('hi') || lower.includes('hello') || lower.includes('hallo')) {
        answer = "Halo! Senang Anda berkunjung. Ada yang bisa saya bantu terkait portofolio Faizul?";
      } else if (lower.includes('skill') || lower.includes('keahlian') || lower.includes('bahasa') || lower.includes('kemampuan')) {
        answer = PRESETS.skills.answer;
      } else if (lower.includes('project') || lower.includes('proyek') || lower.includes('karya') || lower.includes('aplikasi')) {
        answer = PRESETS.projects.answer;
      } else if (lower.includes('contact') || lower.includes('hubungi') || lower.includes('email') || lower.includes('wa')) {
        answer = PRESETS.contact.answer;
      } else if (lower.includes('remote') || lower.includes('kerja') || lower.includes('job') || lower.includes('magang')) {
        answer = PRESETS.remote.answer;
      }

      appendMessage('ai', answer);
    }, 800);
  }

  presetBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const key = btn.getAttribute('data-preset');
      const preset = PRESETS[key];
      if (!preset) return;
      appendMessage('user', preset.question);
      showTypingIndicator();
      setTimeout(() => {
        removeTypingIndicator();
        appendMessage('ai', preset.answer);
      }, 700);
    });
  });

  if (aiChatForm && aiChatInput) {
    aiChatForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const text = aiChatInput.value.trim();
      if (!text) return;
      appendMessage('user', text);
      aiChatInput.value = '';
      handleAiResponse(text);
    });
  }

  // 5. Contact Form Handler
  const contactForm = document.getElementById('contactForm');
  const submitBtn = document.getElementById('contactSubmitBtn');
  const formAlert = document.getElementById('contactFormAlert');

  if (contactForm && submitBtn) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = document.getElementById('contactName')?.value.trim() || '';
      const email = document.getElementById('contactEmail')?.value.trim() || '';
      const message = document.getElementById('contactMessage')?.value.trim() || '';

      if (!name || !email || !message) return;

      const defaultBtnHtml = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>TRANSMITTING_SIGNAL...</span>';

      try {
        const formData = new FormData(contactForm);
        const response = await fetch(contactForm.getAttribute('action') || 'contact.php', {
          method: 'POST',
          body: formData,
          headers: { 'Accept': 'application/json' }
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
          const errText = Array.isArray(payload.errors) && payload.errors.length
            ? payload.errors.join(' ')
            : 'Gagal mengirim pesan. Periksa input Anda.';
          if (formAlert) {
            formAlert.style.display = 'block';
            formAlert.textContent = '> ' + errText;
            formAlert.style.color = '#ba1a1a';
          }
          submitBtn.disabled = false;
          submitBtn.innerHTML = defaultBtnHtml;
          return;
        }

        submitBtn.innerHTML = '<span style="color: var(--accent-green);">✔ TRANSMISSION_COMPLETE!</span>';
        if (formAlert) {
          formAlert.style.display = 'block';
          formAlert.textContent = '> ' + (payload.message || 'Pesan berhasil dikirim. Terima kasih!');
          formAlert.style.color = 'var(--accent-green)';
        }
        contactForm.reset();

        setTimeout(() => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = defaultBtnHtml;
          if (formAlert) formAlert.style.display = 'none';
        }, 5000);
      } catch (err) {
        if (formAlert) {
          formAlert.style.display = 'block';
          formAlert.textContent = '> Tidak dapat terhubung ke server. Coba lagi nanti.';
          formAlert.style.color = '#ba1a1a';
        }
        submitBtn.disabled = false;
        submitBtn.innerHTML = defaultBtnHtml;
      }
    });
  }
});

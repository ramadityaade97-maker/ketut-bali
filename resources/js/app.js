document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('js');
  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const scrollBehavior = reduceMotion ? 'auto' : 'smooth';
  let overlayLockCount = 0;
  const lockPageScroll = () => {
    overlayLockCount += 1;
    if (overlayLockCount === 1) document.body.style.overflow = 'hidden';
  };
  const releasePageScroll = () => {
    overlayLockCount = Math.max(0, overlayLockCount - 1);
    if (overlayLockCount === 0) document.body.style.overflow = '';
  };

  /* Hero Bali video: native loop, fallback, and explicit pause control. */
  (() => {
    const vid = document.getElementById('heroVideo');
    const wrap = vid?.closest('.hero-bg');
    const hero = document.getElementById('home');
    const toggle = document.getElementById('heroVideoToggle');
    if (!vid || !wrap) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      vid.pause();
      wrap.classList.add('is-fallback');
      if (toggle) toggle.style.display = 'none';
      return;
    }

    vid.loop = true;
    let userPaused = false;
    const playVideo = () => vid.play().catch(() => {
      if (toggle) {
        toggle.textContent = 'Play video';
        toggle.setAttribute('aria-label', 'Play background video');
      }
    });
    const syncIcon = () => {
      if (!toggle) return;
      const paused = vid.paused;
      toggle.textContent = paused ? 'Play video' : 'Pause video';
      toggle.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
      toggle.title = paused ? 'Play video' : 'Pause video';
    };

    playVideo();
    vid.addEventListener('error', () => {
      setTimeout(() => {
        if (vid.networkState === 3 || vid.readyState === 0) wrap.classList.add('is-fallback');
      }, 1200);
    });
    let canPlay = false;
    vid.addEventListener('canplay', () => { canPlay = true; wrap.classList.remove('is-fallback'); }, { once: true });
    setTimeout(() => { if (!canPlay && vid.readyState < 2) wrap.classList.add('is-fallback'); }, 4000);

    toggle?.addEventListener('click', () => {
      userPaused = !userPaused;
      if (userPaused) vid.pause();
      else playVideo();
      syncIcon();
    });
    vid.addEventListener('play', syncIcon);
    vid.addEventListener('pause', syncIcon);
    syncIcon();

    if (hero && 'IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) vid.pause();
        else if (!userPaused) playVideo();
        syncIcon();
      }, { threshold: 0.1 }).observe(hero);
    }
  })();

  /* Navbar scroll */
  const navbar = $('#navbar');
  const backTop = $('#backToTop');
  const onScroll = () => {
    const y = window.scrollY;
    if (y > 20) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
    if (y > 600) backTop.classList.add('show');
    else backTop.classList.remove('show');
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Mobile menu */
  const hamb = $('#hamburger');
  const panel = $('#mobilePanel');
  const setMobileMenu = (open) => {
    if (!panel || !hamb) return;
    panel.classList.toggle('open', open);
    hamb.classList.toggle('active', open);
    hamb.setAttribute('aria-expanded', String(open));
    hamb.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    panel.setAttribute('aria-hidden', String(!open));
    panel.toggleAttribute('inert', !open);
  };
  hamb?.addEventListener('click', () => setMobileMenu(!panel.classList.contains('open')));
  $$('#mobilePanel a').forEach(a => a.addEventListener('click', () => setMobileMenu(false)));
  document.addEventListener('click', (e) => {
    if (panel && hamb && !panel.contains(e.target) && !hamb.contains(e.target)) setMobileMenu(false);
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && panel?.classList.contains('open')) {
      setMobileMenu(false);
      hamb?.focus();
    }
  });
  setMobileMenu(false);

  /* Smooth scroll */
  $$('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
      const id = a.getAttribute('href');
      if (id.length > 1) {
        const target = $(id);
        if (target) {
          e.preventDefault();
          const navOffset = window.innerWidth >= 1024 ? 0 : 78;
          const top = target.getBoundingClientRect().top + window.scrollY - navOffset;
          window.scrollTo({ top, behavior: scrollBehavior });
          const linkId = id.slice(1);
          $$('.nav-links a').forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + linkId));
        }
      }
    });
  });

  /* Active nav on scroll */
  const sections = $$('section[id]');
  const navLinks = $$('.nav-links a');
  if ('IntersectionObserver' in window) {
    const observerNav = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          navLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + entry.target.id));
        }
      });
    }, { rootMargin: '-45% 0px -45% 0px', threshold: 0 });
    sections.forEach(s => observerNav.observe(s));
  }

  /* Progressive enhancement: content remains visible when observers are unavailable. */
  const revealEls = $$('.reveal');

  /* Directional reveals: every section after the hero enters from the side its content sits on.
     Left column slides in from the left, right column from the right, full-width blocks alternate. */
  const directionalTargets = revealEls.filter(el =>
    !el.closest('#home, .hero') &&
    !el.classList.contains('reveal--left') &&
    !el.classList.contains('reveal--right') &&
    !el.classList.contains('reveal--pop'));

  const applyRevealDirections = () => {
    if (!directionalTargets.length) return;

    /* Measure without transforms so a previous direction does not skew the result. */
    directionalTargets.forEach(el => { el.style.transition = 'none'; el.style.transform = 'none'; });

    const plan = [];
    const fullWidthCount = new Map();
    directionalTargets.forEach(el => {
      const block = el.closest('.section, .footer');
      if (!block) return;
      const blockRect = block.getBoundingClientRect();
      const rect = el.getBoundingClientRect();
      if (!rect.width || !blockRect.width) return;

      let dir;
      if (rect.width >= blockRect.width * 0.72) {
        const seen = fullWidthCount.get(block) || 0;
        fullWidthCount.set(block, seen + 1);
        dir = seen % 2 === 0 ? 'reveal--left' : 'reveal--right';
      } else {
        dir = (rect.left + rect.width / 2) <= (blockRect.left + blockRect.width / 2) ? 'reveal--left' : 'reveal--right';
      }
      plan.push({ el, dir });
    });

    directionalTargets.forEach(el => { el.style.transition = ''; el.style.transform = ''; });
    plan.forEach(({ el, dir }) => {
      el.classList.remove('reveal--left', 'reveal--right');
      el.classList.add(dir);
    });
  };

  applyRevealDirections();

  let directionResizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(directionResizeTimer);
    directionResizeTimer = setTimeout(applyRevealDirections, 180);
  });
  /* Recompute once images have settled so columns are measured at their final width. */
  window.addEventListener('load', applyRevealDirections);

  if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach(el => el.classList.add('in'));
  } else {
    const revealIO = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); revealIO.unobserve(e.target); } });
    }, { threshold: 0.14 });
    revealEls.forEach(el => revealIO.observe(el));
  }

  /* Animate About Me numbers only after the stats enter the viewport. */
  (() => {
    const stats = $('.stats-grid');
    const counters = $$('.stat-value', stats || document);
    if (!stats || !counters.length) return;

    const finish = () => counters.forEach(counter => {
      counter.textContent = counter.dataset.countTo + counter.dataset.suffix;
    });

    if (reduceMotion || !('IntersectionObserver' in window)) {
      finish();
      return;
    }

    const counterObserver = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      counterObserver.unobserve(stats);

      const duration = 1400;
      const startedAt = performance.now();
      const animate = now => {
        const progress = Math.min((now - startedAt) / duration, 1);
        const easedProgress = 1 - Math.pow(1 - progress, 3);

        counters.forEach(counter => {
          const value = Math.round(Number(counter.dataset.countTo) * easedProgress);
          counter.textContent = value + counter.dataset.suffix;
        });

        if (progress < 1) requestAnimationFrame(animate);
      };

      requestAnimationFrame(animate);
    }, { threshold: 0.35 });

    counterObserver.observe(stats);
  })();

  /* Destination filter + Clustered Show More/Less */
  (() => {
    const destBtns = $$('[data-filter]');
    const destCards = $$('.dest-card');
    const moreWrap = $('#destMoreWrap');
    const moreBtn = $('#destShowMoreBtn');
    const lessBtn = $('#destShowLessBtn');
    const moreCount = $('#destShowMoreCount');
    const visibleNum = $('#destVisibleNum');
    const totalNum = $('#destTotalNum');
    if (!destCards.length || !moreWrap) return;
    const getInitial = () => (window.innerWidth < 640 ? 6 : 8);
    let INITIAL = getInitial();
    let expanded = false;
    let activeFilter = 'all';

    const filteredCards = () => destCards.filter(c => {
      const cat = c.dataset.category;
      return activeFilter === 'all' || cat === activeFilter;
    });

    const applyCluster = () => {
      const filtered = filteredCards();
      const totalFiltered = filtered.length;
      if (totalNum) totalNum.textContent = String(totalFiltered);

      // If filtering (not 'all'), show all matches, hide cluster controls
      if (activeFilter !== 'all') {
        destCards.forEach(c => {
          const cat = c.dataset.category;
          const match = cat === activeFilter;
          c.style.display = match ? '' : 'none';
          c.classList.remove('is-extra-hidden');
        });
        moreWrap.style.display = 'none';
        return;
      }

      // 'all' filter : clustered mode
      if (totalFiltered <= INITIAL) {
        // nothing to hide
        destCards.forEach(c => { c.style.display = ''; c.classList.remove('is-extra-hidden'); });
        moreWrap.style.display = 'none';
        return;
      }

      moreWrap.style.display = '';
      destCards.forEach((c, i) => {
        c.style.display = '';
        if (!expanded && i >= INITIAL) c.classList.add('is-extra-hidden');
        else c.classList.remove('is-extra-hidden');
      });

      const hiddenCount = totalFiltered - INITIAL;
      if (moreCount) moreCount.textContent = '+' + hiddenCount + ' lagi';
      if (visibleNum) visibleNum.textContent = String(expanded ? totalFiltered : INITIAL);
      if (moreBtn) moreBtn.style.display = expanded ? 'none' : '';
      if (lessBtn) lessBtn.style.display = expanded ? '' : 'none';
    };

    destBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        destBtns.forEach(b => { b.classList.remove('active'); b.setAttribute('aria-pressed', 'false'); });
        btn.classList.add('active');
        btn.setAttribute('aria-pressed', 'true');
        activeFilter = btn.dataset.filter || 'all';
        // when switching filter, collapse if going back to all
        if (activeFilter === 'all') expanded = false;
        else expanded = true;
        applyCluster();

      });
    });

    moreBtn?.addEventListener('click', () => {
      expanded = true;
      applyCluster();
      // smooth scroll to first newly revealed card
      const firstHidden = destCards[INITIAL];
      firstHidden?.scrollIntoView({ behavior: scrollBehavior, block: 'center' });
    });
    lessBtn?.addEventListener('click', () => {
      expanded = false;
      applyCluster();
      document.getElementById('destinations')?.scrollIntoView({ behavior: scrollBehavior, block: 'start' });
    });

    // handle resize (INITIAL threshold may change)
    let resizeTo;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTo);
      resizeTo = setTimeout(() => {
        const newInit = getInitial();
        if (newInit !== INITIAL) { INITIAL = newInit; if (!expanded) applyCluster(); }
      }, 180);
    });

    applyCluster();
    window.__destApplyCluster = applyCluster;
  })();

  /* Gallery filter */
  const galBtns = $$('[data-gfilter]');
  const gItems = $$('.g-item');
  galBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      galBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const f = btn.dataset.gfilter;
      gItems.forEach(item => {
        const cat = item.dataset.gcat;
        item.style.display = (f === 'all' || cat === f) ? '' : 'none';
      });
    });
  });

  /* Lightbox */
  const lightbox = $('#lightbox');
  const lbImg = $('#lbImg');
  const lbClose = $('#lbClose');
  const lbPrev = $('#lbPrev');
  const lbNext = $('#lbNext');
  let lbList = [];
  let current = 0;
  let lastLbFocus = null;
  const refreshGList = () => {
    lbList = gItems.filter(el => el.style.display !== 'none').map(el => el.querySelector('img').src);
  };
  const openLb = (src, list = lbList) => {
    if (!lightbox || !lbImg || !src) return;
    if (list.length) lbList = list;
    current = Math.max(0, lbList.indexOf(src));
    lastLbFocus = document.activeElement;
    lbImg.src = lbList[current];
    lightbox.classList.add('open');
    lightbox.setAttribute('aria-hidden', 'false');
    lockPageScroll();
    lbClose?.focus();
  };
  const closeLb = () => {
    if (!lightbox?.classList.contains('open')) return;
    lightbox.classList.remove('open');
    lightbox.setAttribute('aria-hidden', 'true');
    releasePageScroll();
    if (lastLbFocus instanceof HTMLElement) lastLbFocus.focus();
  };
  gItems.forEach((item) => {
    item.addEventListener('click', () => {
      refreshGList();
      openLb(item.querySelector('img').src);
    });
  });
  lbClose?.addEventListener('click', closeLb);
  lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLb(); });
  lbPrev?.addEventListener('click', () => {
    if (!lbList.length) return;
    current = (current - 1 + lbList.length) % lbList.length;
    lbImg.src = lbList[current];
  });
  lbNext?.addEventListener('click', () => {
    if (!lbList.length) return;
    current = (current + 1) % lbList.length;
    lbImg.src = lbList[current];
  });
  document.addEventListener('keydown', (e) => {
    if (!lightbox?.classList.contains('open')) return;
    if (e.key === 'Escape') closeLb();
    if (e.key === 'Tab') {
      const focusable=[...lightbox.querySelectorAll('button:not([disabled])')];
      const first=focusable[0], last=focusable[focusable.length-1];
      if(e.shiftKey && document.activeElement===first){ e.preventDefault(); last?.focus(); }
      else if(!e.shiftKey && document.activeElement===last){ e.preventDefault(); first?.focus(); }
    }
    if (e.key === 'ArrowLeft') lbPrev?.click();
    if (e.key === 'ArrowRight') lbNext?.click();
  });

  /* Testimonial carousel : supports dynamic injected reviews */
  const track = $('#testTrack');
  let _testRebuild = null;
  if (track) {
    let index = 0;
    const dotsWrap = $('#testDots');
    const prevBtn = $('#testPrev');
    const nextBtn = $('#testNext');
    const perView = () => (window.innerWidth < 576 ? 1 : window.innerWidth < 992 ? 2 : 3);
    const getCards = () => [...track.querySelectorAll('.test-card')];
    let dots = [];
    const buildDots = () => {
      const total = getCards().length;
      const pages = Math.max(1, Math.ceil(total / perView()));
      dotsWrap.innerHTML = '';
      dots = [];
      for (let i = 0; i < pages; i++) {
        const d = document.createElement('button');
        d.className = 'dot' + (i === 0 ? ' active' : '');
        d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        d.addEventListener('click', () => goTo(i));
        dotsWrap.appendChild(d);
        dots.push(d);
      }
    };
    const render = () => {
      const pv = perView();
      const cardsNow = getCards();
      cardsNow.forEach((c, i) => {
        const page = Math.floor(index / pv);
        const start = page * pv;
        const end = start + pv;
        c.style.display = (i >= start && i < end) ? '' : 'none';
      });
      const page = Math.floor(index / pv);
      dots.forEach((d, i) => d.classList.toggle('active', i === page));
    };
    const goTo = (page) => {
      const pv = perView();
      const total = getCards().length;
      const pages = Math.max(1, Math.ceil(total / pv));
      let p = Math.max(0, Math.min(page, pages - 1));
      index = p * pv;
      render();
    };
    const step = (dir) => {
      const pv = perView();
      const total = getCards().length;
      const pages = Math.max(1, Math.ceil(total / pv));
      let page = Math.floor(index / pv) + dir;
      if (page < 0) page = pages - 1;
      if (page >= pages) page = 0;
      goTo(page);
    };
    prevBtn?.addEventListener('click', () => step(-1));
    nextBtn?.addEventListener('click', () => step(1));
    let auto = reduceMotion ? null : setInterval(() => step(1), 4200);
    track.addEventListener('mouseenter', () => clearInterval(auto));
    track.addEventListener('mouseleave', () => { if (!reduceMotion) auto = setInterval(() => step(1), 4200); });
    const rebuild = () => { buildDots(); index = 0; render(); };
    window.addEventListener('resize', rebuild);
    _testRebuild = rebuild;
    window.__testRebuild = rebuild;
    buildDots();
    render();
    if (!getCards().length) track.closest('.test-wrap')?.setAttribute('hidden','');
  }

  /* ===== Guest Stories : Comment / Review System (DB-synced) ===== */
  (() => {
    const $panel = $('#reviewFormPanel');
    const $form = $('#reviewForm');
    const $toggleBtn = $('#toggleReviewForm');
    const $closeBtn = $('#closeReviewForm');
    const $name = $('#rvName'), $from = $('#rvFrom'), $text = $('#rvText'), $rating = $('#rvRating');
    const $starsWrap = $('#rvStars');
    const $char = $('#rvChar');
    const $badge = $('#reviewCountBadge'), $listCount = $('#reviewsListCount');
    const $list = $('#reviewsList'), $empty = $('#reviewsEmpty');
    const $submitBtn = $('#rvSubmit');
    if (!$panel || !$form) return;

    const esc = (s) => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    const starsHtml = (n) => '★★★★★'.slice(0,n) + '<span style="color:#E2E8F0">'+'★★★★★'.slice(n)+'</span>';
    const avatarLetter = (name) => (name.trim()[0]||'?').toUpperCase();
    const fmtDate = (iso) => {
      try { return new Date(iso).toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'}); } catch { return ''; }
    };
    const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value || '';

    // Normalize DB row -> UI shape {id, name, from, rating, text, date}
    const normalize = (r) => {
      if (r.from_location !== undefined || r.comment !== undefined) {
        return { id: r.id, name: r.name, from: r.from_location || '', rating: Number(r.rating)||5, text: r.comment||'', date: r.created_at || new Date().toISOString(), is_visible: r.is_visible !== false };
      }
      return { id: r.id, name: r.name, from: r.from||'', rating: Number(r.rating)||5, text: r.text||r.comment||'', date: r.date||r.created_at||new Date().toISOString(), is_visible: r.is_visible !== false };
    };

    // In-memory list (from server)
    let reviews = (Array.isArray(window.__DB_REVIEWS) ? window.__DB_REVIEWS : []).map(normalize);

    const showToast = (msg, isErr) => {
      let t = document.getElementById('rvToast');
      if (!t) { t=document.createElement('div'); t.id='rvToast'; t.className='rv-toast'; document.body.appendChild(t); }
      t.textContent = msg;
      t.style.background = isErr ? '#DC2626' : '#0F172A';
      t.classList.add('show');
      clearTimeout(t._to); t._to=setTimeout(()=>t.classList.remove('show'), 3200);
    };

    let curRating = 5;
    $starsWrap?.querySelectorAll('.rv-star').forEach(btn=>{
      btn.addEventListener('click',()=>{
        curRating = parseInt(btn.dataset.v,10)||5;
        $rating.value = String(curRating);
        $starsWrap.querySelectorAll('.rv-star').forEach(b=> {
          const value = parseInt(b.dataset.v,10) <= curRating;
          b.classList.toggle('active', value);
          b.setAttribute('aria-checked', String(parseInt(b.dataset.v,10) === curRating));
        });
      });
    });
    $starsWrap?.querySelectorAll('.rv-star').forEach(b=>{ const active=parseInt(b.dataset.v,10)<=5; b.classList.toggle('active',active); b.setAttribute('aria-checked',String(parseInt(b.dataset.v,10)===5)); });

    $text?.addEventListener('input',()=>{
      if($char) $char.textContent = String($text.value.length);
      $text.classList.remove('input-err'); $('#rvErrText')?.classList.remove('show');
    });
    $name?.addEventListener('input',()=>{
      $name.classList.remove('input-err'); $('#rvErrName')?.classList.remove('show');
    });

    const openPanel = () => {
      $panel.hidden=false;
      $panel.scrollIntoView({behavior:scrollBehavior, block:'center'});
      setTimeout(()=> $name?.focus(), 300);
      if($toggleBtn) $toggleBtn.textContent='✕ Close Form';
    };
    const closePanel = () => {
      $panel.hidden=true;
      if($toggleBtn) $toggleBtn.textContent='✍️ Write a Review';
    };
    $toggleBtn?.addEventListener('click',()=> { if($panel.hidden) openPanel(); else closePanel(); });
    $closeBtn?.addEventListener('click', closePanel);

    const renderList = () => {
      const n = reviews.length;
      if($badge) $badge.textContent = n + ' comment' + (n!==1?'s':'');
      if($listCount) $listCount.textContent = String(n);
      if(!$list) return;
      $list.innerHTML='';
      if(!n){
        if($empty) $empty.style.display='';
        return;
      }
      if($empty) $empty.style.display='none';
      reviews.forEach(r=>{
        const card=document.createElement('div');
        card.className='rv-card';
        card.innerHTML=`
          <div class="rv-card-head">
            <div class="rv-avatar">${esc(avatarLetter(r.name))}</div>
            <div style="flex:1;min-width:0">
              <div style="font-weight:800;font-family:Montserrat;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${esc(r.name)}</div>
              <div style="color:#64748B;font-size:11px">${esc(r.from||'Guest')} • ${fmtDate(r.date)} <span class="stars" style="margin-left:6px">${starsHtml(r.rating)}</span></div>
            </div>
            <span class="rv-badge" style="background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0">Guest submission</span>
          </div>
          <p>"${esc(r.text)}"</p>
          <div class="rv-meta"><span>Submitted by a visitor</span><span style="margin-left:auto;opacity:.7">${r.rating}/5</span></div>`;
        $list.appendChild(card);
      });
    };

    const injectToCarousel = (r) => {
      const trackEl = $('#testTrack');
      if(!trackEl) return;
      trackEl.closest('.test-wrap')?.removeAttribute('hidden');
      const card=document.createElement('div');
      card.className='test-card';
      card.style.borderLeft='4px solid #38BDF8';
      card.innerHTML=`
        <div class="test-head"><div class="rv-avatar" style="width:48px;height:48px;border-radius:50%">${esc(avatarLetter(r.name))}</div><div><strong>${esc(r.name)}</strong><div style="color:#64748B;font-size:12px">${esc(r.from||'Guest')} • ${fmtDate(r.date)} • <span class="stars">${starsHtml(r.rating)}</span></div></div></div>
        <p>"${esc(r.text)}"</p>`;
      trackEl.prepend(card);
      if(window.__testRebuild) window.__testRebuild();
      else if(typeof _testRebuild==='function') _testRebuild();
    };

    // initial render from server payload
    renderList();
    reviews.slice().reverse().forEach(r=> injectToCarousel(r));

    $form.addEventListener('submit', async (e)=>{
      e.preventDefault();
      let ok=true;
      const nameVal=$name.value.trim();
      const textVal=$text.value.trim();
      if(!nameVal){
        $name.classList.add('input-err'); $('#rvErrName')?.classList.add('show'); ok=false;
      }
      if(!textVal){
        $text.classList.add('input-err'); $('#rvErrText')?.classList.add('show'); ok=false;
      }
      if(!ok){
        showToast('Please complete required fields', true);
        return;
      }
      const payload = {
        name: nameVal,
        from_location: $from.value.trim(),
        rating: curRating,
        comment: textVal,
        _token: csrf()
      };
      const origLabel = $submitBtn ? $submitBtn.textContent : '';
      if($submitBtn){ $submitBtn.disabled=true; $submitBtn.textContent='Posting...'; $submitBtn.style.opacity='.7'; }

      try {
        const res = await fetch('/reviews', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf(),
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(payload)
        });
        const data = await res.json().catch(()=>({}));
        if(!res.ok){
          if(res.status===422 && data.errors){
            const first = Object.values(data.errors)[0]?.[0] || 'Validation failed';
            throw new Error(first);
          }
          throw new Error(data.message || 'Failed to post comment');
        }
        const saved = normalize(data.data || data);
        if (saved.is_visible !== false) {
          reviews.unshift(saved);
          renderList();
          injectToCarousel(saved);
        }
        $form.reset();
        if($char) $char.textContent='0';
        curRating=5; $rating.value='5';
        $starsWrap?.querySelectorAll('.rv-star').forEach(b=>{ const active=parseInt(b.dataset.v,10)<=5; b.classList.toggle('active',active); b.setAttribute('aria-checked',String(parseInt(b.dataset.v,10)===5)); });
        closePanel();
        showToast('Comment submitted. It will appear after review.');
        setTimeout(()=>{
          document.getElementById('reviewsListWrap')?.scrollIntoView({behavior:scrollBehavior, block:'start'});
          const first=$list?.firstElementChild;
          if(first){ first.style.outline='2px solid #38BDF8'; setTimeout(()=>first.style.outline='', 1600); }
        }, 400);

      } catch(err){
        showToast('✕ ' + (err.message || 'Something went wrong'), true);
      } finally {
        if($submitBtn){ $submitBtn.disabled=false; $submitBtn.textContent=origLabel || 'Post Comment →'; $submitBtn.style.opacity=''; }
      }
    });
  })();

  /* Booking form -> kirim ke database via fetch */
  const form = $('#bookingForm');
  const chips = $$('.chip');
  chips.forEach(ch => ch.addEventListener('click', () => {
    chips.forEach(c => { c.classList.remove('active'); c.setAttribute('aria-pressed', 'false'); })
    ch.classList.add('active');
    ch.setAttribute('aria-pressed', 'true');
    const val = ch.dataset.value;
    const input = $('#tourTypeValue');
    if (input) input.value = val;
  }));

  // show server success after redirect (non-AJAX fallback) via data-attribute
  (() => {
    const sb = document.getElementById('successBox');
    if (!sb) return;
    // welcome.blade.php adds data-has-success="1" when Laravel flashed success
    if (sb.dataset.hasSuccess === '1' || sb.dataset.has_success === '1') {
      sb.classList.add('show');
      setTimeout(() => sb.classList.remove('show'), 6000);
    }
  })();

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    let valid = true;
    const required = ['fullName','email','whatsapp','country','guests','vehicle','tourDate','duration'];
    required.forEach(id => {
      const el = $('#' + id);
      const err = $('#err-' + id);
      let ok = true;
      if (!el.value.trim()) ok = false;
      if (id === 'email' && el.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) ok = false;
      if (id === 'whatsapp' && el.value && el.value.replace(/\D/g,'').length < 8) ok = false;
      if (!ok) {
        valid = false;
        el.style.borderColor = '#B91C1C';
        el.setAttribute('aria-invalid', 'true');
        if (err) err.classList.add('show');
      } else {
        el.style.borderColor = '#E2E8F0';
        el.setAttribute('aria-invalid', 'false');
        if (err) err.classList.remove('show');
      }
    });
    const plan = $('#tourPlan');
    const errPlan = $('#err-tourPlan');
    if (!plan.value.trim()) { valid = false; plan.style.borderColor='#B91C1C'; plan.setAttribute('aria-invalid','true'); errPlan?.classList.add('show'); }
    else { plan.style.borderColor='#E2E8F0'; plan.setAttribute('aria-invalid','false'); errPlan?.classList.remove('show'); }

    if (!valid) return;

    const btn = $('#submitBtn');
    const successBox = $('#successBox');
    const errorBox = $('#errorBox');
    const original = btn.innerHTML;
    btn.disabled = true;
    errorBox?.classList.remove('show');
    if (errorBox) errorBox.textContent = '';
    btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:10px"><span style="width:16px;height:16px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;display:inline-block;animation:spin .8s linear infinite"></span> Sending request...</span>';
    if (!$('#spinKey')) {
      const s = document.createElement('style'); s.id='spinKey'; s.textContent='@keyframes spin{to{transform:rotate(360deg)}}'; document.head.appendChild(s);
    }

    try {
      const formData = new FormData(form);
      const token = form.querySelector('input[name="_token"]')?.value;
      const res = await fetch(form.action, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': token || '',
          'Accept': 'application/json'
        },
        body: formData
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok) {
        // validation error from Laravel
        if (res.status === 422 && data.errors) {
          const first = Object.values(data.errors)[0]?.[0] || 'Please check your inputs.';
          throw new Error(first);
        }
        throw new Error(data.message || 'Gagal mengirim booking. Coba lagi.');
      }

      btn.innerHTML = '✓ Request Sent!';
      btn.style.background = '#059669';
      successBox.textContent = 'Booking request sent. Use the WhatsApp button below if you want to continue the conversation.';
      successBox.classList.add('show');
      form.reset();
      chips.forEach(c=>{ c.classList.remove('active'); c.setAttribute('aria-pressed', 'false'); });
      $('#tourTypeValue').value = '';

      setTimeout(()=>{ btn.innerHTML=original; btn.style.background=''; btn.disabled=false; }, 2600);
      setTimeout(()=> successBox.classList.remove('show'), 7000);

    } catch (err) {
      if (errorBox) {
        errorBox.textContent = '✕ ' + (err.message || 'Something went wrong');
        errorBox.classList.add('show');
        errorBox.style.display = 'block';
      }
      btn.innerHTML = original;
      btn.disabled = false;
      btn.style.background = '';
      setTimeout(() => { if(errorBox){ errorBox.classList.remove('show'); errorBox.style.display='none'; } }, 5000);
    }
  });

  // ========== FLEET : BOOK BUTTON SYNC TO BOOKING FORM ==========
  (() => {
    // sync booking select when fleet Book clicked
    const syncVehicle = (val) => {
      const sel = $('#vehicle');
      if(sel){ // ensure option exists, then select
        // if value not in options, add transient selected
        let found=[...sel.options].some(o=>o.value===val);
        if(!found){ const o=document.createElement('option'); o.value=val; o.textContent=val; sel.appendChild(o); }
        sel.value=val; sel.dispatchEvent(new Event('change'));
        sel.style.boxShadow='0 0 0 3px #38BDF8'; setTimeout(()=>sel.style.boxShadow='',900);
      }
    };
    $$('.fleet-book').forEach(a=>{
      a.addEventListener('click', (e)=>{
        const v=a.dataset.vehicle;
        if(v) setTimeout(()=> syncVehicle(v), 150);
      });
    });
  })();

  // ========== CAR IMAGE SLIDER : AUTO (Terios / APV) ==========
  (() => {
    const root = $('#carSlider');
    if(!root) return;
    const slides = $$('.car-slide', root);
    if(slides.length < 2) return;
    let i = 0, timer = null;
    const show = (n) => {
      i = (n + slides.length) % slides.length;
      slides.forEach((s, k)=> s.classList.toggle('is-active', k === i));
    };
    const start = () => { stop(); if (!reduceMotion) timer = setInterval(()=> show(i + 1), 4000); };
    const stop = () => { if(timer){ clearInterval(timer); timer = null; } };
    start();
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    document.addEventListener('visibilitychange', ()=> document.hidden ? stop() : start());
  })();

  // ========== DESTINATION MODAL : LIVELY INTERACTIVE ==========
  const DEST_DATA = {
    'uluwatu': { title:'Uluwatu Temple', loc:'📍 Bukit Peninsula, South Bali', badge:'Temple • Beach • Sunset', rating:'★ 4.9 · 1.2k reviews', img:'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1100&q=80', desc:'Pura Luhur Uluwatu : cliff temple 70m above Indian Ocean. Sunset, Kecak fire dance & cheeky monkeys.', long:'One of Bali\'s six Sad Kahyangan. The cliff, the waves, the chanting at dusk : pure magic. Ketut knows the best spot to avoid crowds and where to sit for Kecak.', highlights:['Cliff edge photo spot','Kecak & Fire Dance (18:00)','Meet the resident macaques : safely!'], itinerary:['14:00 Pickup from hotel','15:30 Coffee & ocean viewpoint','16:30 Explore Uluwatu Temple','18:00 Kecak Fire Dance','19:30 Dinner at Jimbaran (optional)','21:00 Back to hotel'], gallery:['https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80'], info:{best:'Dry season Apr to Oct, arrive 16:30 for golden hour', duration:'Half day ~6h', includes:'Private car, driver and guide, sarong, mineral water', tips:'Bring sunglasses, keep belongings close (monkeys!), sarong provided'} },
    'tanah-lot': { title:'Tanah Lot', loc:'📍 Tabanan, West Bali', badge:'Temple • Iconic Sunset', rating:'★ 4.8 · 980 reviews', img:'https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=1100&q=80', desc:'Sea temple on a rock that looks floating at high tide. Most photographed sunset in Bali.', long:'Built in 16th century by Dang Hyang Nirartha. At high tide isolated : at low tide you can walk closer. Sunset silhouette magic. Ketut times visit with tide chart.', highlights:['Floating temple illusion','Sunset silhouette photography','Pasar Seni art market nearby'], itinerary:['15:00 Pickup','16:00 Taman Ayun Temple (optional)','17:00 Arrive Tanah Lot, explore','18:15 Sunset','19:00 Dinner','20:00 Return'], gallery:['https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80'], info:{best:'Sunset visit, check tide times', duration:'Half day', includes:'Private transport, guide, entrance assistance', tips:'Wear easy shoes, modest dress for temple area'} },
    'tegallalang': { title:'Tegallalang Rice Terrace', loc:'📍 Ubud, Central Bali', badge:'Nature • Culture', rating:'★ 4.9 · 2.1k reviews', img:'https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=1100&q=80', desc:'Layered emerald terraces. Jungle swing, Luwak coffee, lunch with valley view.', long:'UNESCO Subak irrigation turns hillsides into green steps. Best in morning light. Includes swing, zipline and local warung lunch.', highlights:['Jungle swing 78m high','Coffee plantation tasting','Warung with terrace view'], itinerary:['07:30 Pickup (morning light!)','08:30 Tegallalang exploration','10:00 Swing & photo','10:45 Coffee tasting','12:00 Lunch','13:30 Ubud center'], gallery:['https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=600&q=80'], info:{best:'07:00 to 10:00 before crowds & heat', duration:'Half day can combine with Ubud', includes:'Car, guide, swing ticket optional', tips:'Hat, sunscreen, light shoes'} },
    'kintamani': { title:'Kintamani', loc:'📍 Bangli, North East Bali', badge:'Nature • Volcano', rating:'★ 4.7 · 860 reviews', img:'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1100&q=80', desc:'Mount Batur & Lake Batur panorama. Cool air, volcanic hot springs, lunch above caldera.', long:'Active volcano 1.717m, lake in caldera. Sunrise Jeep or trek, black lava fields and Toya Devasya hot springs nearby.', highlights:['Caldera viewpoint 1.500m','Hot springs (optional)','Black lava offroad'], itinerary:['08:00 Pickup','10:00 Kintamani viewpoint','11:30 Hot springs','13:00 Lunch with volcano view','15:00 Return via Tegallalang'], gallery:['https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1501554728187-ce583db33af7?auto=format&fit=crop&w=600&q=80'], info:{best:'Clear morning for best visibility', duration:'Full day', includes:'Car, guide, lunch optional', tips:'Bring light jacket : cooler up here'} },
    'nusa-penida': { title:'Nusa Penida', loc:'📍 Nusa Islands', badge:'Adventure • Beach', rating:'★ 4.9 · 3.4k reviews', img:'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1100&q=80', desc:'Kelingking T Rex cliff, Diamond Beach, snorkeling with manta rays. Day trip by fast boat.', long:'Full island tour West + East or snorkeling package. Ketut arranges fast boat, local driver on island, best snorkel spots.', highlights:['Kelingking viewpoint','Diamond & Atuh Beach','Manta Point snorkeling'], itinerary:['06:30 Sanur harbor','07:30 Fast boat 45min','08:30 West Penida (Kelingking, Broken Beach)','12:00 Lunch','13:30 East / Snorkeling','16:00 Boat back'], gallery:['https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80'], info:{best:'Calm sea Apr to Oct, start early', duration:'Full day 12h', includes:'Fast boat, island car, lunch, snorkel gear (opt)', tips:'Motion sickness pill if needed, reef safe sunscreen'} },
    'tirta-empul': { title:'Tirta Empul', loc:'📍 Tampaksiring, Gianyar', badge:'Culture • Temple', rating:'★ 4.8 · 740 reviews', img:'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1100&q=80', desc:'Sacred springs for Melukat purification : queue to 30 holy fountains, deeply spiritual.', long:'Tirta Empul means holy spring. Balinese Hindu purification ritual melukat. Ketut explains meaning, helps with canang offering, respects temple rules.', highlights:['Melukat purification ritual','Canang offering making','Ancient spring architecture'], itinerary:['08:00 Pickup','09:00 Tirta Empul & Melukat','11:00 Gunung Kawi (optional)','12:00 Lunch','13:30 Back via Ubud'], gallery:['https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80'], info:{best:'Morning, fewer queues', duration:'Half day', includes:'Car, guide, sarong', tips:'Bring change of clothes, women in menstruation cannot enter water'} },
    'seminyak': { title:'Seminyak', loc:'📍 Badung, South Bali', badge:'Beach • Lifestyle', rating:'★ 4.6 · 1.1k reviews', img:'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1100&q=80', desc:'Boutiques, beach clubs, spa & sunset cocktails.', long:'Chic beach strip. Potato Head, KU DE TA, boutique shopping, spa, sunset dinner. Great for half day relaxing.', highlights:['Potato Head & beach clubs','Boutique shopping','Spa & sunset'], itinerary:['15:00 Pickup','15:30 Spa','17:00 Beach club pool','18:30 Sunset dinner','20:30 Return'], gallery:['https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80'], info:{best:'Afternoon for sunset vibe', duration:'Half day', includes:'Car, guide, free time', tips:'Book beach club bed in high season'} },
    'ubud': { title:'Ubud', loc:'📍 Gianyar, Central Bali', badge:'Culture • Arts', rating:'★ 4.9 · 2.8k reviews', img:'https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=1100&q=80', desc:'Art village: Monkey Forest, palace, market, galleries, jungle retreats.', long:'Cultural heart of Bali. Walk Campuhan Ridge, visit Saraswati Temple, Monkey Forest, traditional dance. Ketut knows hidden warungs!', highlights:['Monkey Forest','Ubud Palace & Market','Campuhan Ridge walk'], itinerary:['09:00 Pickup','09:30 Monkey Forest','11:00 Palace & Market','12:30 Lunch (Bebek Bengil)','14:00 Campuhan Ridge','15:30 Return'], gallery:['https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=600&q=80'], info:{best:'Morning less crowded', duration:'Full day flexible', includes:'Car, guide', tips:'Watch belongings near monkeys'} },
    'gili-trawangan': { title:'Gili Trawangan', loc:'📍 Gili Islands, Lombok', badge:'Beach • Island', rating:'★ 4.9 · 1.5k reviews', img:'https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=1100&q=80', desc:'Vibrant car free island. Snorkel with turtles, sunset swings, beach nightlife.', long:'Largest Gili : bikes & cidomo only. Turtle Point snorkeling guaranteed, ocean swing, wide beach party at night.', highlights:['Snorkel with sea turtles','Ocean swing sunset','No motor vehicles'], itinerary:['07:30 Fast boat from Bali','10:30 Arrive Gili T','11:00 Snorkeling','13:00 Lunch','15:00 Bike around island','Sunset swing'], gallery:['https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80'], info:{best:'Dry season for calm crossing', duration:'Day trip or 1N stay', includes:'Fast boat arranged, bike included', tips:'Stay overnight if you love nightlife, bring cash'} },
    'gili-air': { title:'Gili Air', loc:'📍 Gili Islands, Lombok', badge:'Beach • Honeymoon', rating:'★ 4.8 · 920 reviews', img:'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=600&q=80', desc:'Quiet honeymoon Gili : white sand, clear water, slow life. Perfect for couples.', long:'The middle Gili : calm, romantic, snorkeling from shore. Best for honeymoon & families seeking quiet.', highlights:['Couple friendly calm beach','Shore snorkeling','Yoga & barefoot cafes'], itinerary:['08:00 Fast boat','11:00 Check in beachfront','11:30 Snorkeling','13:00 Seafood lunch','Sunset chill'], gallery:['https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=600&q=80'], info:{best:'Anytime, best sunsets west side', duration:'Day trip or stay', includes:'Fast boat, snorkel gear', tips:'No cars : bring easy sandals'} },
    'lempuyang': { title:'Lempuyang : Gate of Heaven', loc:'📍 Karangasem, East Bali', badge:'Temple • Iconic', rating:'★ 4.9 · 2.3k reviews', img:'https://upload.wikimedia.org/wikipedia/commons/9/93/Pura_Lempuyang_Luhur.jpg', desc:'Split gate framing Mount Agung : most Instagrammed gate in Bali. Best at sunrise!', long:'Pura Lempuyang Luhur : 1.700 steps to top, but famous Gate at middle temple. Mirror photo trick by local photographer. Combine with Tirta Gangga.', highlights:['Gate of Heaven mirror shot','Mount Agung backdrop','Tirta Gangga nearby'], itinerary:['04:30 Pickup (sunrise effort!)','06:30 Arrive early, no queue','07:30 Photos & temple','09:00 Tirta Gangga','11:00 Lunch','13:00 Return'], gallery:['https://upload.wikimedia.org/wikipedia/commons/9/93/Pura_Lempuyang_Luhur.jpg','https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=600&q=80'], info:{best:'Arrive 06:30 to 07:00 to avoid 3h queue', duration:'Full day East Bali', includes:'Car, sarong, photo helper tip', tips:'Strict dress code : sarong required, no drone'} },
    'besakih': { title:'Besakih : Mother Temple', loc:'📍 Karangasem, Mt. Agung slopes', badge:'Temple • Mother Temple', rating:'★ 4.9 · 1k reviews', img:'https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=1100&q=80', desc:"Bali's Mother Temple : 23 temples on Agung slopes, largest & holiest, 1.000 years old.", long:'Pura Besakih survived 1963 eruption : lava stopped at gate. Majestic meru towers, ceremonies often. Need licensed temple guide inside.', highlights:['23 temples in one complex','Meru tower roofs','Survived lava : sacred miracle'], itinerary:['07:00 Pickup','09:00 Besakih guided tour','11:00 Penglipuran village (optional)','13:00 Lunch','15:00 Return'], gallery:['https://images.unsplash.com/photo-1523531294919-4bcd7c65e216?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=600&q=80'], info:{best:'Morning ceremony chance higher', duration:'Full day', includes:'Car, local temple guide', tips:'Bring small donation, beware pushy guides : Ketut arranges trusted one'} },
    'jeep-sunrise': { title:'Jeep Sunrise : Mount Batur', loc:'📍 Kintamani Caldera • 04:00 Pickup', badge:'🔥 Adventure • Sunrise', rating:'★ 4.9 · 428 reviews', img:'https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=1100&q=80', desc:'NO HIKING! 4×4 Jeep drives you to sunrise point. Black lava, caldera view & hot springs!', long:'Vintage Jeep to 1.400m viewpoint. Sun rise over Agung & Lake Batur, explore black lava field from 1963 eruption, egg cooked in volcanic steam! Perfect for families & beginners.', highlights:['No trekking : Jeep does climb','Black lava field adventure','Breakfast with volcano view + hot springs'], itinerary:['04:00 Pickup (blanket provided)','05:15 Jeep base, 4WD up','05:50 Sunrise : coffee & breakfast','07:00 Black lava exploration','08:30 Hot springs (optional)','10:30 Back to hotel'], gallery:['https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1486938069211-58238e8b4ab3?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80'], info:{best:'Every day, dry season clearer', duration:'Half day 6 to 7h, back by 11:00', includes:'Jeep, driver, breakfast, entrance, hot springs optional', tips:'Warm jacket! 10°C at dawn. Kids friendly'} },
    'batur-tracking': { title:'Batur Tracking : Sunrise Trek', loc:'📍 Mt. Batur 1.717 mdpl • Start 02:30', badge:'⛰ Adventure • Trekking', rating:'★ 4.9 · 512 reviews', img:'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1100&q=80', desc:'Guided summit trek above clouds for legendary sunrise. Headlamp, breakfast on volcano & hot spring after.', long:'Classic bucket list. 5km up, 2h guided trek with licensed guide. Summit 1.717m : sunrise over Lombok & Agung, banana sandwich cooked by steam, monkeys at peak. Moderate fitness.', highlights:['Sunrise above cloud ocean','Volcanic steam egg & sandwich','Natural hot spring reward'], itinerary:['02:30 Pickup','04:00 Base, guide & headlamp','06:00 Summit sunrise & breakfast','07:30 Descent','09:00 Hot springs','11:30 Back'], gallery:['https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1501554728187-ce583db33af7?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=600&q=80'], info:{best:'Dry season less slippery', duration:'Full morning 8 to 9h', includes:'Licensed trek guide, headlamp, breakfast, water, hot springs optional', tips:'Fitness: medium (2h up). Bring small backpack & 1L water. Not for <10yo'} },
    'snorkeling': { title:'Snorkeling : Blue Lagoon & Tanjung Jepun', loc:'📍 Padang Bai, East Bali • 07:30 Pickup', badge:'🐠 Adventure • Beach', rating:'★ 4.9 · 876 reviews', img:'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1100&q=80', desc:'Two top spots in one trip : Blue Lagoon & Tanjung Jepun. Clear water, coral gardens, tropical fish & turtles!', long:'East Bali\'s calmest snorkeling : no strong current. 2 snorkel sessions (1h each), boat with shade, full gear, guide in water, lunch & shower included. 90% turtle sighting at Tanjung Jepun! Beginners & kids friendly.', highlights:['2 snorkel spots : 2×1 hour','Turtle sighting chance ~90%','All gear + lunch + boat included'], itinerary:['07:30 Pickup from hotel','09:00 Arrive Padang Bai, board boat','09:30 Snorkeling Blue Lagoon (1h)','10:30 Move to Tanjung Jepun (1h)','12:00 Lunch at beachfront resto','13:00 Shower & relax','14:00 Return to hotel'], gallery:['https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80'], info:{best:'Morning calm water : Apr to Oct clearest', duration:'Half day ~7h, back by 15:00', includes:'Private car, boat, snorkel gear, guide, lunch, towel, shower', tips:'Bring reef safe sunscreen, underwater camera. Life jacket provided. Non swimmers welcome!'} },
    'ubud-swing': { title:'Ubud Swing : Jungle Swing Experience', loc:'📍 Ubud, Central Bali • Near Tegallalang', badge:'🌿 Adventure • Nature', rating:'★ 4.9 · 1.4k reviews', img:'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1100&q=80', desc:'Swing high above the jungle valley : heart thumping, dress flowing, epic rice terrace backdrop!', long:'Bali\'s most Instagrammed swing : 10 to 78 meters high! Multiple swings + bird nests with valley view. Professional photo included. Combine with Tegallalang, coffee plantation & temple in one Ubud day.', highlights:['Swings 10m to 78m high','Bird nest & valley photo spots','Dress rental & photographer included'], itinerary:['08:00 Pickup','09:30 Ubud Swing (1.5h session)','11:00 Tegallalang Rice Terrace','11:45 Coffee tasting','12:30 Lunch with valley view','14:00 Optional: Tirta Empul or Monkey Forest','15:30 Back'], gallery:['https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=600&q=80','https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?auto=format&fit=crop&w=600&q=80'], info:{best:'Morning light 09:00 to 11:00 best for photos', duration:'Half day, easily combine with Ubud tour', includes:'Private car, swing entrance, dress rental (opt), guide as photographer', tips:'Wear comfortable clothes, long flowy dress looks amazing! Secure phone with strap.'} }
  };
  const DEST_PHOTOS = {
    'uluwatu': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c6/Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-04.jpg/1280px-Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-04.jpg',alt:'Uluwatu Temple above the Indian Ocean at sunset'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/aa/Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-03.jpg/1280px-Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-03.jpg',alt:'Uluwatu Temple on the cliff in Bali'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/7b/Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-05.jpg/1280px-Kuta_Bali_Indonesia_Pura-Luhur-Uluwatu-05.jpg',alt:'Uluwatu cliff temple with a coastal sunset view'}
    ],
    'tanah-lot': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/64/Tanah-Lot_Bali_Indonesia_Pura-Tanah-Lot-01.jpg/1280px-Tanah-Lot_Bali_Indonesia_Pura-Tanah-Lot-01.jpg',alt:'Tanah Lot sea temple at sunset'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3a/Bali_-_Pura_Tanah_Lot%2C_20220827_1003_1124.jpg/1280px-Bali_-_Pura_Tanah_Lot%2C_20220827_1003_1124.jpg',alt:'Tanah Lot temple surrounded by the sea at high tide'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/70/Tanah_Lot%2C_Bali%2C_Indonesia%2C_20220827_0959_1118.jpg/1280px-Tanah_Lot%2C_Bali%2C_Indonesia%2C_20220827_0959_1118.jpg',alt:'Tanah Lot coastal temple in West Bali'}
    ],
    'tegallalang': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/1280px-Rice_terraces%2C_Bali.jpg',alt:'Layered Tegallalang rice terraces in Bali'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c5/Tegallalang_rice_terraces_SF0001.jpg/1280px-Tegallalang_rice_terraces_SF0001.jpg',alt:'Green Tegallalang rice terrace landscape'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3a/Tegallalang_Rice_Terraces_Bali.jpg/1280px-Tegallalang_Rice_Terraces_Bali.jpg',alt:'Tegallalang rice fields and traditional irrigation'}
    ],
    'kintamani': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/36/Mount_batur_and_lake.jpg/1280px-Mount_batur_and_lake.jpg',alt:'Mount Batur and Lake Batur from the Kintamani caldera'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/db/Mount_Batur%2C_Bangli%2C_Kintamani_-_Bali.jpg/1280px-Mount_Batur%2C_Bangli%2C_Kintamani_-_Bali.jpg',alt:'Mount Batur rising above Kintamani'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/82/Gunung_Batur%2C_Kintamani_MWD_22.jpg/1280px-Gunung_Batur%2C_Kintamani_MWD_22.jpg',alt:'Batur volcano landscape near Kintamani'}
    ],
    'nusa-penida': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/19/Kelingking_Beach_%28T-Rex_Bay%29_of_Nusa_Penida%2C_Bali_%282025%29_-_img_02.jpg/1280px-Kelingking_Beach_%28T-Rex_Bay%29_of_Nusa_Penida%2C_Bali_%282025%29_-_img_02.jpg',alt:'Kelingking Beach and its T-Rex shaped cliff on Nusa Penida'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/11/Kelingking_Beach_%28T-Rex_Bay%29_of_Nusa_Penida%2C_Bali_%282025%29_-_img_08.jpg/1280px-Kelingking_Beach_%28T-Rex_Bay%29_of_Nusa_Penida%2C_Bali_%282025%29_-_img_08.jpg',alt:'Nusa Penida Kelingking coastline from above'},
      {src:'https://upload.wikimedia.org/wikipedia/commons/9/9a/Snorkeling-with-manta-penida.jpg',alt:'Manta ray snorkeling around Nusa Penida'}
    ],
    'tirta-empul': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/bd/Tirta_Empul_Temple.jpg/1280px-Tirta_Empul_Temple.jpg',alt:'Tirta Empul temple and sacred spring pools'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/48/Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_03.jpg/1280px-Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_03.jpg',alt:'Melukat purification ritual at Tirta Empul'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/1b/Tirta_Empul_Indonesia.jpg/1280px-Tirta_Empul_Indonesia.jpg',alt:'Tirta Empul sacred water temple in Bali'}
    ],
    'seminyak': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f4/Seminyak_Beach_at_sunset.jpg/1280px-Seminyak_Beach_at_sunset.jpg',alt:'Seminyak Beach at sunset'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/bf/Seminyak_Beach_02.jpg/1280px-Seminyak_Beach_02.jpg',alt:'Seminyak coastline and beach in Bali'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/9/96/Seminyak_Beach_01.jpg/1280px-Seminyak_Beach_01.jpg',alt:'Seminyak beach with the Bukit Peninsula in the distance'}
    ],
    'ubud': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/89/Houses_over_Tukad_Ubud_river_ravine_in_Ubud%2C_Bali%2C_20220823_0920_0270.jpg/1280px-Houses_over_Tukad_Ubud_river_ravine_in_Ubud%2C_Bali%2C_20220823_0920_0270.jpg',alt:'Ubud houses above the Tukad Ubud river ravine'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e6/Fields_in_Ubud%2C_Bali%2C_Indonesia%2C_20220823_0957_0314.jpg/1280px-Fields_in_Ubud%2C_Bali%2C_Indonesia%2C_20220823_0957_0314.jpg',alt:'Rice fields around Ubud'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/7a/Paddy_fields_and_houses_in_Ubud%2C_Bali%2C_Indonesia%2C_20220823_0949_0305.jpg/1280px-Paddy_fields_and_houses_in_Ubud%2C_Bali%2C_Indonesia%2C_20220823_0949_0305.jpg',alt:'Ubud paddy fields and traditional houses'}
    ],
    'gili-trawangan': [
      {src:'https://upload.wikimedia.org/wikipedia/commons/0/0a/Gili_Trawangan_from_Gili_Meno.jpg',alt:'Gili Trawangan island seen from Gili Meno'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/ad/People_on_the_beach%2C_Gili_Trawangan_%28island%29%2C_Indonesia.jpg/1280px-People_on_the_beach%2C_Gili_Trawangan_%28island%29%2C_Indonesia.jpg',alt:'Beach scene on Gili Trawangan'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/df/Gili_Islands_%26_Gunung_Rinjiani%2C_Lombok%2C_Indonesia.jpg/1280px-Gili_Islands_%26_Gunung_Rinjiani%2C_Lombok%2C_Indonesia.jpg',alt:'Gili Trawangan and Mount Rinjiani across the Lombok Strait'}
    ],
    'gili-air': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/05/Gili_Air_banner_Harbour_area.jpg/1280px-Gili_Air_banner_Harbour_area.jpg',alt:'Gili Air harbour and island entrance'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c8/Gili-Air-%D0%93%D0%B8%D0%BB%D0%B8-%D0%90%D0%B8%D1%80.jpg/1280px-Gili-Air-%D0%93%D0%B8%D0%BB%D0%B8-%D0%90%D0%B8%D1%80.jpg',alt:'Gili Air village gate near the beach'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a0/Gili_Islands%2C_Brigantine%2C_Bali_Sea%2C_Indonesia.jpg/1280px-Gili_Islands%2C_Brigantine%2C_Bali_Sea%2C_Indonesia.jpg',alt:'Clear sea and neighboring island near Gili Air'}
    ],
    'lempuyang': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/fa/Bali_Pura_Lempuyang_Luhur.jpg/1280px-Bali_Pura_Lempuyang_Luhur.jpg',alt:'Pura Lempuyang Luhur on Mount Lempuyang'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f1/Pura_Lempuyang_Luhur%2C_Gunung_Lempuyang%2C_Bali_%28492079834%29_cropped.jpg/1280px-Pura_Lempuyang_Luhur%2C_Gunung_Lempuyang%2C_Bali_%28492079834%29_cropped.jpg',alt:'Lempuyang temple split gate and Mount Agung setting'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/1c/Lempuyang_5.jpg/1280px-Lempuyang_5.jpg',alt:'Lush approach road to the Lempuyang temple complex'}
    ],
    'besakih': [
      {src:'https://upload.wikimedia.org/wikipedia/commons/0/02/Mother_Temple_of_Besakih.jpg',alt:'Mother Temple of Besakih with its meru towers'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/4f/Besakih_Bali_Indonesia_Pura-Besakih-02.jpg/1280px-Besakih_Bali_Indonesia_Pura-Besakih-02.jpg',alt:'Besakih temple complex on the slopes of Mount Agung'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/70/Besakih_Bali_Indonesia_Pura-Besakih-01.jpg/1280px-Besakih_Bali_Indonesia_Pura-Besakih-01.jpg',alt:'Besakih temple architecture in East Bali'}
    ],
    'jeep-sunrise': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/48/Sunrise_at_Mt_Batur%2C_Bali.jpg/1280px-Sunrise_at_Mt_Batur%2C_Bali.jpg',alt:'Sunrise over Mount Batur from the Kintamani caldera'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/04/Mount_Batur_Bali_1.jpg/1280px-Mount_Batur_Bali_1.jpg',alt:'Mount Batur volcano above the Bali caldera'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/36/Mount_batur_and_lake.jpg/1280px-Mount_batur_and_lake.jpg',alt:'Lake Batur and Mount Batur panorama for a jeep sunrise route'}
    ],
    'batur-tracking': [
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2f/Sunrise_from_Mount_Batur.jpg/1280px-Sunrise_from_Mount_Batur.jpg',alt:'Sunrise view from the Mount Batur summit'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/80/Waiting_sunrise_at_Batur_Mountain.jpg/1280px-Waiting_sunrise_at_Batur_Mountain.jpg',alt:'Hikers waiting for sunrise at Mount Batur'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3d/Sunrise_at_Batur_mountain.jpg/1280px-Sunrise_at_Batur_mountain.jpg',alt:'Early morning light over Mount Batur during a sunrise trek'}
    ],
    'snorkeling': [
      {src:'https://upload.wikimedia.org/wikipedia/commons/6/6e/Snorkeling_Pemuteran_Bali_1.jpg',alt:'Snorkeling above a coral reef in Bali'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/ef/Blue_Lagoon%2CNusa_Lembongan-Bali.jpg/1280px-Blue_Lagoon%2CNusa_Lembongan-Bali.jpg',alt:'Blue Lagoon coastline near Bali for a snorkeling trip'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a5/Unexpected_Encounter_%28219429781%29.jpeg/1280px-Unexpected_Encounter_%28219429781%29.jpeg',alt:'Snorkeler exploring the clear water around Padang Bai'}
    ],
    'ubud-swing': [
      {src:'https://upload.wikimedia.org/wikipedia/commons/0/0f/Terrace_River_Pool_Swing_Bali.jpg',alt:'Jungle swing at the Tegallalang rice terrace attraction'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/1280px-Rice_terraces%2C_Bali.jpg',alt:'Rice terrace valley view from an Ubud swing'},
      {src:'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c5/Tegallalang_rice_terraces_SF0001.jpg/1280px-Tegallalang_rice_terraces_SF0001.jpg',alt:'Tegallalang rice terraces near the Ubud swing route'}
    ]
  };
  Object.entries(DEST_PHOTOS).forEach(([slug, photos])=>{
    const destination=DEST_DATA[slug];
    if(!destination) return;
    destination.img=photos[0].src;
    destination.gallery=photos;
    const cardImage=document.querySelector(`.dest-card[data-slug="${CSS.escape(slug)}"] .dest-img img`);
    if(cardImage){
      cardImage.src=photos[0].src;
      cardImage.alt=photos[0].alt;
      cardImage.onerror=()=>{ cardImage.onerror=null; cardImage.src=photos[1].src; };
    }
  });
  const modal = $('#destModal');
  const dmImg = $('#dmImg'), dmBadge=$('#dmBadge'), dmTitle=$('#dmTitle'), dmLoc=$('#dmLoc'), dmRating=$('#dmRating'), dmClose=$('#dmClose'), dmBackdrop=$('#dmBackdrop'), dmShare=$('#dmShare'), dmBook=$('#dmBook'), dmWa=$('#dmWa');
  const panes={ overview:$('#pane-overview'), itinerary:$('#pane-itinerary'), gallery:$('#pane-gallery'), info:$('#pane-info') };
  let currentSlug=null;
  let lastModalFocus=null;
  const renderOverview=(d)=>{ panes.overview.innerHTML=`<div class="dm-grid2"><div><p style="color:#334155;line-height:1.75">${d.long}</p><div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">${d.highlights.map(h=>`<span style="background:#F0F9FF;border:1px solid #BAE6FD;color:#0369A1;padding:7px 12px;border-radius:999px;font-size:12.5px;font-weight:700">✦ ${h}</span>`).join('')}</div><ul class="dm-list" style="margin-top:16px"><li><i>⏱</i><span><b>${d.info.duration}</b> : ${d.info.best}</span></li><li><i>✓</i><span>Private driver Ketut : flexible, no rushing</span></li><li><i>📷</i><span>Ketut is your photographer : best angles free!</span></li></ul></div><div><div class="dm-mini" style="background:linear-gradient(135deg,#0F172A,#1E293B);color:#fff;border:none"><b style="color:#7DD3FC;font-size:13px;letter-spacing:.06em">WHY WITH KETUT?</b><p style="color:#CBD5E1;margin-top:6px">Local guide • Flexible routes • Ask for a clear quote</p></div><div class="dm-mini" style="margin-top:10px"><b>📦 Includes</b><p>${d.info.includes}</p></div><div style="margin-top:10px;display:grid;grid-template-columns:1fr 1fr;gap:8px"><div style="background:#ECFDF5;border:1px solid #A7F3D0;border-radius:12px;padding:10px;text-align:center"><b style="font-size:18px">Route</b><br><span style="font-size:11px;color:#065F46">Planning</span></div><div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:12px;padding:10px;text-align:center"><b style="font-size:13px">Private</b><br><span style="font-size:11px;color:#92400E">Car & Guide</span></div></div></div></div>`; };
  const renderItinerary=(d)=>{ panes.itinerary.innerHTML=`<h4 style="font-weight:800;margin-bottom:12px">⏰ Sample Timeline</h4><ul class="dm-list">${d.itinerary.map((s,i)=>`<li><i>${i+1}</i><span>${s}</span></li>`).join('')}</ul><div style="margin-top:14px;background:#F8FAFC;border:1px dashed #CBD5E1;border-radius:12px;padding:12px 14px;color:#64748B;font-size:13px">💡 Timeline flexible : want longer at a spot? Just tell Ketut! He adapts on the spot.</div>`; };
  const renderGallery=(d)=>{
    const gallery=d.gallery.map(item=>typeof item==='string'?{src:item,alt:`${d.title} in Bali`}:item);
    panes.gallery.innerHTML=`<div class="dm-gallery">${gallery.map(item=>`<button class="dm-gallery-item" type="button" aria-label="Open larger photo: ${item.alt}"><img src="${item.src}" alt="${item.alt}" loading="lazy" decoding="async"></button>`).join('')}</div><p class="dm-gallery-hint">Select an image to enlarge</p>`;
    const buttons=[...panes.gallery.querySelectorAll('.dm-gallery-item')];
    buttons.forEach((button,index)=>{
      const image=button.querySelector('img');
      image.addEventListener('error',()=>{ image.onerror=null; image.src=gallery[(index+1)%gallery.length].src; });
      button.addEventListener('click',()=>{
        const images=buttons.map(item=>item.querySelector('img'));
        const sources=images.map(img=>img.currentSrc||img.src);
        openLb(sources[index],sources);
      });
    });
  };
  const renderInfo=(d)=>{ panes.info.innerHTML=`<div class="dm-cards"><div class="dm-mini"><b>🌤 Best Time</b><p>${d.info.best}</p></div><div class="dm-mini"><b>⏱ Duration</b><p>${d.info.duration}</p></div><div class="dm-mini"><b>🎒 What to Bring</b><p>${d.info.tips}</p></div><div class="dm-mini"><b>📦 Includes</b><p>${d.info.includes}</p></div></div><div style="margin-top:14px;background:#FFF7ED;border:1px solid #FED7AA;border-radius:14px;padding:14px;display:flex;gap:12px;align-items:center"><span style="width:38px;height:38px;border-radius:10px;background:#F59E0B;color:#fff;display:grid;place-items:center;flex-shrink:0">!</span><span style="font-size:13px;color:#92400E"><b>Ketut Tip:</b> Message Ketut before booking : he checks weather, tide & ceremony calendar for your date.</span></div>`; };
  const setActiveTab = (name) => {
    $$('.dm-tab').forEach(tab => {
      const active = tab.dataset.tab === name;
      tab.classList.toggle('active', active);
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
    });
    Object.entries(panes).forEach(([key, pane]) => {
      const active = key === name;
      pane.classList.toggle('active', active);
      pane.setAttribute('aria-hidden', String(!active));
    });
  };
  const openDest=(slug)=>{
    const d=DEST_DATA[slug];
    if(!d||!modal) return;
    const wasOpen=modal.classList.contains('open');
    if(!wasOpen) lastModalFocus=document.activeElement;
    currentSlug=slug;
    const cardImgEl = document.querySelector(`.dest-card[data-slug="${CSS.escape(slug)}"] .dest-img img`) || document.querySelector(`.dest-card[data-slug="${slug}"] .dest-img img`);
    const mainSrc = cardImgEl ? (cardImgEl.currentSrc || cardImgEl.src) : d.img;
    dmImg.src=mainSrc;
    dmImg.alt=d.title;
    dmImg.onerror=()=>{ dmImg.onerror=null; dmImg.src=d.img; };
    dmBadge.textContent=d.badge;
    dmTitle.textContent=d.title;
    dmLoc.textContent=d.loc;
    dmRating.textContent='Ask about availability';
    renderOverview(d); renderItinerary(d); renderGallery(d); renderInfo(d);
    setActiveTab('overview');
    modal.classList.add('open');
    modal.setAttribute('aria-hidden','false');
    if(!wasOpen) lockPageScroll();
    dmClose?.focus();
    history.replaceState(null,'','#dest-'+slug);
    const whatsapp=document.querySelector('meta[name="business-whatsapp"]')?.content || '';
    const msg=`Hi Ketut! I want to ask about ${d.title}. ${d.loc}. Please share price and availability.`;
    dmWa.href=`https://wa.me/${whatsapp}?text=${encodeURIComponent(msg)}`;
    dmBook.onclick=(e)=>{
      e.preventDefault();
      closeDest();
      const plan=$('#tourPlan'), tourVal=$('#tourTypeValue');
      if(plan) plan.value=`${d.title}. ${d.loc}. Highlights: ${d.highlights.join(', ')}.`;
      if(tourVal) tourVal.value='Custom Tour';
      $$('.chip').forEach(c=>{ const active=c.dataset.value==='Custom Tour'; c.classList.toggle('active',active); c.setAttribute('aria-pressed',String(active)); });
      const target=$('#booking');
      const navOffset = window.innerWidth >= 1024 ? 0 : 78;
      if(target) window.scrollTo({top:target.getBoundingClientRect().top+window.scrollY-navOffset,behavior:scrollBehavior});
      plan?.focus();
    };
  };
  const closeDest=()=>{
    if(!modal?.classList.contains('open')) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden','true');
    releasePageScroll();
    currentSlug=null;
    if(location.hash.startsWith('#dest-')) history.replaceState(null,'',location.pathname+location.search);
    if(lastModalFocus instanceof HTMLElement) lastModalFocus.focus();
  };
  $$('.js-open-dest').forEach(btn=>{ btn.addEventListener('click',(e)=>{ e.stopPropagation(); const s=btn.dataset.slug||btn.closest('.dest-card')?.dataset.slug; if(s) openDest(s); }); });
  $$('.dest-card[data-slug]').forEach(card=>card.addEventListener('click',(e)=>{ if(e.target.closest('button,a')) return; const s=card.dataset.slug; if(s) openDest(s); }));
  $$('.dm-tab').forEach((tab,index,tabs)=>{
    tab.addEventListener('click',()=>setActiveTab(tab.dataset.tab));
    tab.addEventListener('keydown',(e)=>{
      if(!['ArrowLeft','ArrowRight','Home','End'].includes(e.key)) return;
      e.preventDefault();
      const next=e.key==='Home'?0:e.key==='End'?tabs.length-1:(index+(e.key==='ArrowRight'?1:-1)+tabs.length)%tabs.length;
      setActiveTab(tabs[next].dataset.tab);
      tabs[next].focus();
    });
  });
  dmClose?.addEventListener('click',closeDest); dmBackdrop?.addEventListener('click',closeDest);
  dmShare?.addEventListener('click', async()=>{ const d=DEST_DATA[currentSlug]; if(!d) return; const url=location.href, text=`${d.title}. ${d.desc} ${url}`; if(navigator.share){ try{ await navigator.share({title:d.title,text:d.desc,url}); }catch{} } else if(navigator.clipboard){ await navigator.clipboard.writeText(text); dmShare.textContent='✓'; setTimeout(()=>dmShare.textContent='↗',1400); } else { const whatsapp=document.querySelector('meta[name="business-whatsapp"]')?.content || ''; window.open(`https://wa.me/${whatsapp}?text=${encodeURIComponent(text)}`,'_blank','noopener'); } });
  document.addEventListener('keydown',(e)=>{
    if(!modal?.classList.contains('open')) return;
    if(e.key==='Escape'){ closeDest(); return; }
    if(e.key!=='Tab') return;
    const focusable=[...modal.querySelectorAll('button:not([disabled]),a[href],input,select,textarea,[tabindex]:not([tabindex="-1"])')].filter(el=>el.offsetParent!==null);
    if(!focusable.length) return;
    const first=focusable[0], last=focusable[focusable.length-1];
    if(e.shiftKey && document.activeElement===first){ e.preventDefault(); last.focus(); }
    else if(!e.shiftKey && document.activeElement===last){ e.preventDefault(); first.focus(); }
  });
  if(location.hash.startsWith('#dest-')){ const s=location.hash.replace('#dest-',''); setTimeout(()=>openDest(s),400); }

  // ========== HERO SLIDER : FAN ULTRA SMOOTH: expo + RAF stagger + lock ==========
  // Photos synced 1:1 to Explore "Beautiful Destinations" cards
  (() => {
    const track = $('#heroSliderTrack');
    const viewport = $('#heroViewport');
    const dotsWrap = $('#heroDots');
    if (!track || !dotsWrap || typeof DEST_DATA === 'undefined') return;
    const slugs = Object.keys(DEST_DATA).slice(0, 6);
    if (!slugs.length) return;

    // Build map slug -> {img,title,loc,desc,badge,rating} from Explore grid so hero 1:1 identical
    const exploreDataMap = {};
    $$('.dest-card[data-slug]').forEach(card => {
      const slug = card.dataset.slug;
      if (!slug) return;
      const imgEl = card.querySelector('.dest-img img');
      const src = imgEl ? (imgEl.currentSrc || imgEl.src) : '';
      const title = card.querySelector('.dest-body h4')?.textContent?.trim() || '';
      const loc = card.querySelector('.dest-body .loc')?.textContent?.trim() || '';
      const desc = card.querySelector('.dest-body p')?.textContent?.trim() || '';
      const badge = card.querySelector('.dest-badge')?.textContent?.trim() || '';
      const rating = card.querySelector('.dest-foot span:last-child')?.textContent?.trim() || '';
      exploreDataMap[slug] = { img: src, title, loc, desc, badge, rating };
    });

    const escH = (s) => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    const cleanLoc = (s) => String(s || '').replace(/^📍\s*/, '').trim();
    const totalSlides = String(slugs.length).padStart(2, '0');
    track.innerHTML = slugs.map((slug, index) => {
      const d = DEST_DATA[slug];
      const ex = exploreDataMap[slug] || {};
      const heroSrc = ex.img || d.img;
      const heroTitle = ex.title || d.title;
      const heroLoc = cleanLoc(ex.loc || d.loc);
      const heroDesc = ex.desc || d.desc;
      const heroBadge = ex.badge || d.badge;
      const slideNum = String(index + 1).padStart(2, '0');
      return `<div class="hero-slide is-hidden" role="listitem" tabindex="0" aria-label="Open details for ${escH(heroTitle)}" data-slug="${escH(slug)}">
        <div class="hero-slide-media">
          <img src="${heroSrc}" alt="${escH(heroTitle)}" loading="${index === 0 ? 'eager' : 'lazy'}" decoding="async" onerror="this.onerror=null;this.src='${d.img}'">
          ${heroBadge ? `<span class="hs-badge">${escH(heroBadge)}</span>` : ''}
        </div>
        <div class="hero-slide-body">
          <h4>${escH(heroTitle)}</h4>
          <div class="hs-loc">${escH(heroLoc)}</div>
          <p class="hs-desc">${escH(heroDesc)}</p>
          <div class="hero-slide-foot">
            <span class="hs-index" aria-hidden="true">${slideNum} / ${totalSlides}</span>
            <span class="hs-cta">View route</span>
          </div>
        </div>
      </div>`;
    }).join('');

    let idx = 0;
    let prevIdx = null;
    const INTERVAL = 3200;
    const FIRST_INTERVAL = 2000;
    let timer = null;
    let isAnimating = false, unlockT = null;
    let firstRun = true;

    slugs.forEach((_, i) => {
      const b = document.createElement('button');
      b.className = 'hero-dot' + (i === 0 ? ' active' : '');
      b.type = 'button';
      b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      b.addEventListener('click', () => go(i));
      dotsWrap.appendChild(b);
    });
    const dots = [...dotsWrap.children];
    const slides = [...track.children];

    const applyClasses = () => {
      const n = slugs.length;
      isAnimating = true;
      clearTimeout(unlockT);

      // first frame: assign delays + classes in one write batch
      // double rAF ensures previous transform flushed -> buttery transition
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          slides.forEach((el, i) => {
            el.classList.remove('is-active','is-next','is-next2','is-exit','is-hidden');
            const off = (i - idx + n) % n;
            // stagger dipercepat
            let delay = '0ms';
            if (off === 1) delay = '30ms';
            else if (off === 2) delay = '65ms';
            if (prevIdx !== null && i === prevIdx && off !== 0 && off !==1 && off !==2) delay = '0ms';
            el.style.transitionDelay = delay;
            if (off === 0) el.classList.add('is-active');
            else if (off === 1) el.classList.add('is-next');
            else if (off === 2) el.classList.add('is-next2');
            else if (prevIdx !== null && i === prevIdx) el.classList.add('is-exit');
            else el.classList.add('is-hidden');
          });
          dots.forEach((d, i) => d.classList.toggle('active', i === idx));
        });
      });

      if (prevIdx !== null) {
        const ex = slides[prevIdx];
        if (ex) setTimeout(() => {
          if (ex.classList.contains('is-exit')) {
            ex.classList.remove('is-exit');
            ex.classList.add('is-hidden');
            ex.style.transitionDelay = '0ms';
          }
        }, 420);
      }
      unlockT = setTimeout(() => { isAnimating = false; }, 500);
    };

    const restartAuto = () => {
      clearInterval(timer);
      if (reduceMotion) return;
      const interval = firstRun ? FIRST_INTERVAL : INTERVAL;
      timer = setInterval(() => { if (!isAnimating) { firstRun = false; step(1); } }, interval);
    };

    const go = (i) => {
      const n = slugs.length;
      const target = (i % n + n) % n;
      if (target === idx) {  restartAuto(); return; }
      if (isAnimating) return;
      prevIdx = idx;
      idx = target;
      applyClasses();
      
      restartAuto();
    };
    const step = (dir) => {
      if (isAnimating) return;
      const n = slugs.length;
      prevIdx = idx;
      idx = (idx + dir + n) % n;
      applyClasses();
      
      restartAuto();
    };

    track.addEventListener('click', (e) => {
      const slide = e.target.closest('.hero-slide.is-active');
      const s = slide?.dataset.slug;
      if (s) openDest(s);
    });
    track.addEventListener('keydown', (e) => {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      const slide = e.target.closest('.hero-slide.is-active');
      if (!slide) return;
      e.preventDefault();
      openDest(slide.dataset.slug);
    });

    let sx = 0;
    viewport?.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; clearInterval(timer); }, { passive: true });
    viewport?.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 36) step(dx < 0 ? 1 : -1);
      else {  restartAuto(); }
    }, { passive: true });
    viewport?.addEventListener('mouseenter', () => { clearInterval(timer); });
    viewport?.addEventListener('mouseleave', () => {  restartAuto(); });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) clearInterval(timer);
      else {  restartAuto(); }
    });

    // initial: no stagger delay
    slides.forEach((el, i) => {
      const off = (i - idx + slugs.length) % slugs.length;
      el.classList.remove('is-hidden');
      if (off === 0) el.classList.add('is-active');
      else if (off === 1) el.classList.add('is-next');
      else if (off === 2) el.classList.add('is-next2');
      else el.classList.add('is-hidden');
    });
    dots.forEach((d,i)=> d.classList.toggle('active', i===0));
     restartAuto();
  })();

  // back to top
  backTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: scrollBehavior }));
});

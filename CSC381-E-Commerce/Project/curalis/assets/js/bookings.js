document.addEventListener("DOMContentLoaded", () => {

  // Show bookings created by the local payment simulation.
  const simulatedBookings = JSON.parse(localStorage.getItem('curalisBookings') || '[]');
  const bookingsUpcomingView = document.getElementById('upcomingView');
  const upcomingLabel = bookingsUpcomingView.querySelectorAll('.section-label')[1];
  function relativeDate(booking) {
    const scheduled = new Date(booking.scheduledDate || booking.date);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    scheduled.setHours(0, 0, 0, 0);
    const days = Math.round((scheduled - today) / 86400000);
    if (days === 0) return 'Today';
    if (days === 1) return 'In 1 day';
    if (days > 1) return `In ${days} days`;
    return 'Past';
  }
  simulatedBookings.forEach((booking, index) => {
    const card = document.createElement('div');
    card.className = 'booking-card dark simulated-booking';
    card.innerHTML = `
      <div class="bc-top">
        <div class="bc-avatar">AK</div>
        <div class="bc-info"><h3>Dr. ${booking.doctor}</h3><p>${booking.specialty}</p></div>
        <span class="bc-badge">${relativeDate(booking)}</span>
      </div>
      <div class="bc-details">
        <div><p class="bd-label">Date</p><p class="bd-value">${booking.date}</p></div>
        <div><p class="bd-label">Time</p><p class="bd-value">${booking.time}</p></div>
        <div><p class="bd-label">Type</p><p class="bd-value">${booking.type}</p></div>
      </div>
      <div class="bc-payment-ref">Simulation transaction: ${booking.transactionId}</div>
      <div class="bc-actions"><button class="bc-btn cancel">Cancel</button></div>`;
    if (upcomingLabel) upcomingLabel.insertAdjacentElement('afterend', card);
  });

  // ── Nav ──────────────────────────────────────────────────────────
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
      if (item.dataset.page) window.location.href = item.dataset.page;
    });
  });

  // ── Profile menu ─────────────────────────────────────────────────
  const profilePic  = document.getElementById('profilePic');
  const profileMenu = document.getElementById('profileMenu');
  profilePic.addEventListener('click', (e) => { e.stopPropagation(); profileMenu.classList.toggle('open'); });
  document.addEventListener('click', () => profileMenu.classList.remove('open'));
  profileMenu.addEventListener('click', e => e.stopPropagation());
  document.getElementById('btnLogout').addEventListener('click', () => {
    sessionStorage.clear(); localStorage.clear();
    window.location.href = 'index.html';
  });
  document.getElementById('btnLanguages').addEventListener('click', () => {
    profileMenu.classList.remove('open');
    alert('Language selection coming soon.');
  });
  document.getElementById('btnEditCard').addEventListener('click', () => profileMenu.classList.remove('open'));

  // ── Tab toggle: Upcoming / Completed ─────────────────────────────
  const tabUpcoming  = document.getElementById('tabUpcoming');
  const tabCompleted = document.getElementById('tabCompleted');
  const upcomingView  = document.getElementById('upcomingView');
  const completedView = document.getElementById('completedView');

  tabUpcoming.addEventListener('click', () => {
    tabUpcoming.classList.add('active');
    tabCompleted.classList.remove('active');
    upcomingView.style.display  = 'block';
    completedView.style.display = 'none';
  });

  tabCompleted.addEventListener('click', () => {
    tabCompleted.classList.add('active');
    tabUpcoming.classList.remove('active');
    completedView.style.display = 'block';
    upcomingView.style.display  = 'none';
  });

  // ── Booking card button effects ───────────────────────────────────
  document.querySelectorAll('.bc-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      this.style.transform = 'scale(0.95)';
      setTimeout(() => { this.style.transform = ''; }, 150);
    });
  });

  // ── Emoji rating selection ────────────────────────────────────────
  document.querySelectorAll('.emoji-row').forEach(row => {
    row.querySelectorAll('.emoji-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        // Deselect all in this row, select clicked
        row.querySelectorAll('.emoji-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
      });
    });
  });

  // ── Cancel booking confirmation ───────────────────────────────────
  document.querySelectorAll('.bc-btn.cancel').forEach(btn => {
    btn.addEventListener('click', () => {
      if (confirm('Are you sure you want to cancel this booking?')) {
        const card = btn.closest('.booking-card');
        card.style.opacity = '0';
        card.style.transform = 'scale(0.97)';
        card.style.transition = 'opacity .3s, transform .3s';
        setTimeout(() => { card.remove(); }, 300);
      }
    });
  });

  // ── Reschedule (placeholder) ──────────────────────────────────────
  document.querySelectorAll('.bc-btn.outline').forEach(btn => {
    if (btn.textContent.trim() === 'Reschedule') {
      btn.addEventListener('click', () => {
        alert('Rescheduling coming soon.');
      });
    }
  });

});

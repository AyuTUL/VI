document.addEventListener("DOMContentLoaded", () => {

  //Nav 
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => { if (item.dataset.page) window.location.href = item.dataset.page; });
  });

  //Profile menu 
  const profilePic  = document.getElementById('profilePic');
  const profileMenu = document.getElementById('profileMenu');
  profilePic.addEventListener('click', (e) => { e.stopPropagation(); profileMenu.classList.toggle('open'); });
  document.addEventListener('click', () => profileMenu.classList.remove('open'));
  profileMenu.addEventListener('click', e => e.stopPropagation());
  document.getElementById('btnLogout').addEventListener('click', () => { sessionStorage.clear(); localStorage.clear(); window.location.href = 'index.html'; });
  document.getElementById('btnLanguages').addEventListener('click', () => { profileMenu.classList.remove('open'); alert('Language selection coming soon.'); });
  document.getElementById('btnEditCard').addEventListener('click', () => profileMenu.classList.remove('open'));

  //Modal
  const overlay    = document.getElementById('modalOverlay');
  const step1el    = document.getElementById('step1');
  const step2el    = document.getElementById('step2');
  const step3el    = document.getElementById('step3');
  const step4el    = document.getElementById('step4');
  const confirmScr = document.getElementById('confirmScreen');
  const modal      = document.getElementById('bookingModal');

  //Step indicators
  const s1ind  = document.getElementById('step1ind');
  const s2ind  = document.getElementById('step2ind');
  const s3ind  = document.getElementById('step3ind');
  const s4ind  = document.getElementById('step4ind');
  const line1  = document.getElementById('line1');
  const line2  = document.getElementById('line2');
  const line3  = document.getElementById('line3');

  //State
  let selectedType    = null;
  let selectedTypeSub = null;
  let selectedDate    = null;
  let selectedDateISO = null;
  let selectedSlot    = null;
  let selectedGateway = 'eSewa';

  //Step indicator helper 
  function setStep(n) {
    [s1ind, s2ind, s3ind, s4ind].forEach((s, i) => {
      s.classList.remove('active', 'done');
      if (i + 1 < n)  s.classList.add('done');
      if (i + 1 === n) s.classList.add('active');
    });
    line1.classList.toggle('done', n > 1);
    line2.classList.toggle('done', n > 2);
    line3.classList.toggle('done', n > 3);

    step1el.style.display    = n === 1 ? 'flex' : 'none';
    step2el.style.display    = n === 2 ? 'flex' : 'none';
    step3el.style.display    = n === 3 ? 'flex' : 'none';
    step4el.style.display    = n === 4 ? 'flex' : 'none';
    confirmScr.style.display = 'none';

    if (n === 1) { step1el.style.flexDirection = 'column'; step1el.style.gap = '16px'; }
    if (n === 2) { step2el.style.flexDirection = 'column'; step2el.style.gap = '12px'; }
    if (n === 3) { step3el.style.flexDirection = 'column'; step3el.style.gap = '16px'; }
    if (n === 4) { step4el.style.flexDirection = 'column'; step4el.style.gap = '14px'; }
  }

  //Open / close 
  function openModal() {
    selectedType = null; selectedTypeSub = null;
    selectedDate = null; selectedDateISO = null; selectedSlot = null;
    selectedGateway = 'eSewa';

    document.querySelectorAll('.type-btn').forEach(b => b.classList.remove('selected'));
    document.getElementById('typeSummary').style.display = 'none';
    document.getElementById('toStep2Btn').disabled = true;
    document.getElementById('demoAccount').value = '';
    document.getElementById('demoPin').value = '';
    document.getElementById('paymentError').textContent = '';
    document.querySelectorAll('.gateway-btn').forEach((b, i) => b.classList.toggle('selected', i === 0));
    document.getElementById('gatewayTitle').textContent = 'eSewa account';

    overlay.classList.add('open');
    setStep(1);
  }

  function closeModal() { overlay.classList.remove('open'); }

  document.getElementById('openBooking').addEventListener('click', openModal);
  document.getElementById('cancelBtn').addEventListener('click', closeModal);
  overlay.addEventListener('click', (e) => { if (e.target === overlay) closeModal(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

  //Step 1:
  document.querySelectorAll('.type-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.type-btn').forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');
      selectedType    = btn.dataset.type;
      selectedTypeSub = btn.dataset.sub;

      //summary 
      const summary = document.getElementById('typeSummary');
      document.getElementById('ssType').textContent = selectedType;
      document.getElementById('ssSub').textContent  = selectedTypeSub;
      summary.style.display = 'flex';

      document.getElementById('toStep2Btn').disabled = false;
    });
  });

  document.getElementById('toStep2Btn').addEventListener('click', () => {
    buildDateRow();
    setStep(2);
  });

  //Step 2:
  const slotsByDay = {
    0: ['9:00 AM','11:30 AM','3:45 PM'],
    1: ['6:00 AM','9:00 AM','11:30 AM','1:30 PM','3:45 PM','7:00 PM'],
    2: ['6:00 AM','9:00 AM','11:30 AM','1:30 PM','3:45 PM','7:00 PM'],
    3: ['9:00 AM','1:30 PM','7:00 PM'],
    4: ['6:00 AM','11:30 AM','3:45 PM','7:00 PM'],
    5: ['9:00 AM','11:30 AM','1:30 PM'],
    6: ['9:00 AM','3:45 PM'],
  };

  const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

  function buildDateRow() {
    const dateRow = document.getElementById('dateRow');
    dateRow.innerHTML = '';
    selectedDate = null; selectedDateISO = null; selectedSlot = null;

    const today = new Date();
    for (let i = 0; i < 7; i++) {
      const d = new Date(today);
      d.setDate(today.getDate() + i);
      const btn = document.createElement('button');
      btn.className = 'date-btn';
      btn.dataset.date = d.toLocaleDateString('en-US', { weekday:'long', month:'long', day:'numeric' });
      btn.dataset.iso  = d.toISOString();
      btn.dataset.day  = d.getDay();
      btn.innerHTML = `<span class="date-day">${days[d.getDay()]}</span><span class="date-num">${d.getDate()}</span>`;
      btn.addEventListener('click', () => selectDate(btn));
      dateRow.appendChild(btn);
    }

    document.getElementById('slotsPlaceholder').style.display = 'block';
    document.getElementById('slotsGrid').style.display = 'none';
    document.getElementById('toStep3Btn').disabled = true;
  }

  function selectDate(btn) {
    document.querySelectorAll('.date-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedDate = btn.dataset.date;
    selectedDateISO = btn.dataset.iso;
    selectedSlot = null;

    const slots = slotsByDay[parseInt(btn.dataset.day)] || ['9:00 AM','2:00 PM'];
    const grid  = document.getElementById('slotsGrid');
    grid.innerHTML = '';
    slots.forEach(slot => {
      const s = document.createElement('button');
      s.className   = 'slot-btn';
      s.textContent = slot;
      s.addEventListener('click', () => selectSlot(s, slot));
      grid.appendChild(s);
    });

    document.getElementById('slotsPlaceholder').style.display = 'none';
    grid.style.display = 'grid';
    document.getElementById('toStep3Btn').disabled = true;
  }

  function selectSlot(btn, slot) {
    document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedSlot = slot;
    document.getElementById('toStep3Btn').disabled = false;
  }

  document.getElementById('backToStep1Btn').addEventListener('click', () => setStep(1));

  document.getElementById('toStep3Btn').addEventListener('click', () => {
    document.getElementById('cfType').textContent = selectedType;
    document.getElementById('cfDate').textContent = selectedDate;
    document.getElementById('cfTime').textContent = selectedSlot;
    setStep(3);
  });

  //Step 3:
  document.getElementById('backToStep2Btn').addEventListener('click', () => setStep(2));

  document.getElementById('confirmBtn').addEventListener('click', () => {
    setStep(4);
  });

  // Simulated eSewa/Khalti checkout. This deliberately stays client-side so it
  // can be replaced later with a real server-created payment request.
  document.querySelectorAll('.gateway-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.gateway-btn').forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');
      selectedGateway = btn.dataset.gateway;
      document.getElementById('gatewayTitle').textContent = `${selectedGateway} account`;
      document.getElementById('paymentError').textContent = '';
    });
  });

  document.getElementById('cancelPaymentBtn').addEventListener('click', () => {
    document.getElementById('paymentError').textContent = '';
    setStep(3);
  });

  function showPaymentFailure(message) {
    const error = document.getElementById('paymentError');
    error.textContent = message;
    error.classList.add('visible');
  }

  document.getElementById('simulateFailureBtn').addEventListener('click', () => {
    showPaymentFailure(`${selectedGateway} declined this demo transaction. Try again or switch wallets.`);
  });

  document.getElementById('payBtn').addEventListener('click', () => {
    const account = document.getElementById('demoAccount').value.trim();
    const pin = document.getElementById('demoPin').value.trim();
    if (!/^\d{10}$/.test(account) || !/^\d{4,6}$/.test(pin)) {
      showPaymentFailure('Enter a 10-digit demo account ID and a 4–6 digit PIN.');
      return;
    }

    const transactionId = `SIM-${Date.now().toString().slice(-8)}`;
    const booking = {
      doctor: 'Apurva K.C', specialty: 'Pediatrician', type: selectedType,
      date: selectedDate, time: selectedSlot, amount: 75,
      scheduledDate: selectedDateISO,
      gateway: selectedGateway, transactionId, status: 'paid',
      createdAt: new Date().toISOString()
    };
    const bookings = JSON.parse(localStorage.getItem('curalisBookings') || '[]');
    bookings.unshift(booking);
    localStorage.setItem('curalisBookings', JSON.stringify(bookings));

    document.getElementById('cfDoctorFinal').textContent = 'Apurva K.C';
    document.getElementById('cfTypeFinal').textContent   = selectedType;
    document.getElementById('cfDateFinal').textContent   = selectedDate;
    document.getElementById('cfTimeFinal').textContent   = selectedSlot;
    document.getElementById('cfPaymentFinal').textContent = `Paid via ${selectedGateway}`;

    // Show all steps as done
    [s1ind, s2ind, s3ind, s4ind].forEach(s => { s.classList.remove('active'); s.classList.add('done'); });
    line1.classList.add('done'); line2.classList.add('done'); line3.classList.add('done');

    // Replace the payment view completely before revealing confirmation.
    step1el.style.display    = 'none';
    step2el.style.display    = 'none';
    step3el.style.display    = 'none';
    step4el.style.display    = 'none';
    confirmScr.style.display = 'flex';
    confirmScr.style.flexDirection = 'column';
    confirmScr.style.gap = '20px';
    modal.scrollTop = 0;
  });

  //  Confirmed actions 
  document.getElementById('doneBtn').addEventListener('click', closeModal);
  document.getElementById('viewBookingBtn').addEventListener('click', () => { window.location.href = 'bookings.html'; });

});

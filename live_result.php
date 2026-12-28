<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kerala Lottery | Official Live Result Updates</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'sans-serif'] },
          colors: {
            keralaGreen: { 900: '#063322', 800: '#0a4d34', 700: '#0f6846', 600: '#158057' },
            keralaGold: { 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706' }
          }
        }
      }
    };
  </script>
  <style>
    @keyframes marquee {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee {
      display: flex;
      width: max-content;
      animation: marquee 26s linear infinite;
    }
  </style>
</head>
<body class="font-sans bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

  <!-- Top Ticker -->
  <div class="bg-keralaGreen-900 text-amber-300 text-xs sm:text-sm font-semibold py-2.5 overflow-hidden border-b border-amber-500/30">
    <div class="animate-marquee whitespace-nowrap">
      <span class="px-6 tracking-wide">KERALA LOTTERY &nbsp;|&nbsp; • &nbsp; LIVE RESULT UPDATES &nbsp;|&nbsp; • &nbsp; RESULT TIME: 03:00 PM AND 07:00 PM LIVE</span>
      <span class="px-6 tracking-wide">KERALA LOTTERY &nbsp;|&nbsp; • &nbsp; LIVE RESULT UPDATES &nbsp;|&nbsp; • &nbsp; RESULT TIME: 03:00 PM AND 07:00 PM LIVE</span>
      <span class="px-6 tracking-wide">KERALA LOTTERY &nbsp;|&nbsp; • &nbsp; LIVE RESULT UPDATES &nbsp;|&nbsp; • &nbsp; RESULT TIME: 03:00 PM AND 07:00 PM LIVE</span>
    </div>
  </div>

  <!-- Header -->
  <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 h-16 sm:h-20 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="https://i.imgur.com/FO2zfya.jpeg" alt="Kerala Lottery Logo" class="w-11 h-11 rounded-full border-2 border-keralaGold-500" />
        <div>
          <span class="text-lg sm:text-2xl font-black text-keralaGreen-800 block leading-none">KERALA LOTTERY</span>
          <span class="text-[10px] sm:text-xs font-semibold text-keralaGold-600 tracking-widest uppercase">Official Live Result Portal</span>
        </div>
      </div>
      <span id="liveBadge" class="px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-extrabold flex items-center gap-1.5">
        <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span> LIVE
      </span>
    </div>
  </header>

  <!-- Hero & Search -->
  <section class="bg-gradient-to-r from-keralaGreen-900 via-keralaGreen-800 to-keralaGreen-900 text-white py-12 px-4 border-b-4 border-keralaGold-500 text-center">
    <h1 class="text-3xl sm:text-5xl font-black">Check Your <span class="text-keralaGold-400">Winning Result</span></h1>
    <p class="mt-2 text-emerald-100 text-sm sm:text-base max-w-xl mx-auto">
      Apna Ticket Number, Booking ID ya Mobile Number dalein aur turant apna Live Result & Win Prize dekhein.
    </p>

    <div class="max-w-xl mx-auto mt-6">
      <input
        id="searchInput"
        type="text"
        placeholder="Search Ticket No (e.g. KL884284), Booking ID, ya Mobile..."
        class="w-full px-5 py-4 rounded-2xl text-slate-900 font-bold text-base shadow-xl focus:outline-none focus:ring-4 focus:ring-keralaGold-400"
      />
    </div>
  </section>

  <!-- Results Grid -->
  <main class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-xl sm:text-2xl font-black text-keralaGreen-900">🏆 Approved Winning Tickets</h2>
      <span id="resultCount" class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-800">Loading...</span>
    </div>

    <div id="resultsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <p class="col-span-full text-center text-slate-500 py-10">Live results load ho rahe hain...</p>
    </div>
  </main>

  <!-- Firebase Live Sync -->
  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getDatabase, ref, onValue } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-database.js";

    // ⚠️ SAME FIREBASE CONFIG YAHAN BHI PASTE KAREIN
    const firebaseConfig = {
      apiKey: "YOUR_API_KEY",
      authDomain: "YOUR_PROJECT_ID.firebaseapp.com",
      databaseURL: "https://YOUR_PROJECT_ID-default-rtdb.firebaseio.com",
      projectId: "YOUR_PROJECT_ID",
      storageBucket: "YOUR_PROJECT_ID.appspot.com",
      messagingSenderId: "YOUR_SENDER_ID",
      appId: "YOUR_APP_ID"
    };

    const app = initializeApp(firebaseConfig);
    const db = getDatabase(app);
    const ticketsRef = ref(db, 'tickets');

    let approvedTickets = [];

    function renderResults() {
      const query = document.getElementById('searchInput').value.trim().toLowerCase();
      const container = document.getElementById('resultsContainer');

      const filtered = approvedTickets.filter(t =>
        (t.ticket_number || '').toLowerCase().includes(query) ||
        (t.booking_id || '').toLowerCase().includes(query) ||
        (t.mobile || '').toLowerCase().includes(query) ||
        (t.full_name || '').toLowerCase().includes(query)
      );

      document.getElementById('resultCount').textContent = `${filtered.length} Ticket(s) Live`;

      if (!filtered.length) {
        container.innerHTML = '<div class="col-span-full text-center bg-white rounded-3xl p-10 border border-slate-200 text-slate-500 font-semibold">Koi approved ticket match nahi hua.</div>';
        return;
      }

      container.innerHTML = filtered.map(t => `
        <div class="bg-white rounded-3xl p-6 shadow-md border-2 border-keralaGold-400/60 hover:shadow-xl transition relative overflow-hidden">
          <div class="flex items-center justify-between mb-3">
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase">✅ Approved</span>
            <span class="text-xs font-bold text-slate-400">${t.booking_id}</span>
          </div>

          <h3 class="text-2xl font-black text-keralaGreen-900 tracking-wider">${t.ticket_number}</h3>
          <p class="text-sm font-bold text-slate-600 mt-1">${t.scheme}</p>
          <p class="text-xs text-slate-500 mt-0.5">Winner: <strong>${t.full_name}</strong></p>

          <div class="mt-4 p-4 rounded-2xl bg-gradient-to-r from-keralaGreen-900 to-keralaGreen-800 text-white text-center">
            <span class="text-[11px] uppercase tracking-widest text-keralaGold-400 font-bold block">Winning Prize</span>
            <span class="text-xl sm:text-2xl font-black text-white mt-0.5 block">${t.win_prize || 'Check Soon'}</span>
          </div>
        </div>
      `).join('');
    }

    // Real-time listener from Firebase
    onValue(ticketsRef, (snapshot) => {
      const val = snapshot.val();
      if (!val) {
        approvedTickets = [];
      } else {
        // Sirf APPROVED tickets ko filter karke dikhayega
        approvedTickets = Object.values(val)
          .filter(t => t.status === 'approved')
          .reverse();
      }
      renderResults();
    });

    document.getElementById('searchInput').addEventListener('input', renderResults);
  </script>
</body>
</html>

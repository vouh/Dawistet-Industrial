// Enquiries, quotes and orders store (demo: persisted in this browser's localStorage).
// Enquiries are written by the public quote form; the /admin dashboard manages all three.
(function () {
  const KEYS = {
    enquiries: 'dawistet_enquiries_v1',
    quotes: 'dawistet_quotes_v1',
    orders: 'dawistet_orders_v1'
  };

  function read(name) {
    try { return JSON.parse(localStorage.getItem(KEYS[name])) || []; } catch (e) { return []; }
  }

  function write(name, list) {
    try { localStorage.setItem(KEYS[name], JSON.stringify(list)); return true; } catch (e) { return false; }
  }

  // Short, human-readable reference numbers: Q-0001, O-0001
  function nextRef(name, prefix) {
    const n = read(name).reduce((max, r) => Math.max(max, parseInt(String(r.ref).split('-')[1]) || 0), 0);
    return prefix + '-' + String(n + 1).padStart(4, '0');
  }

  window.Records = {
    KEYS,
    all: read,
    save: write,
    add(name, rec) {
      const list = [{ id: 'r' + Date.now().toString(36) + Math.random().toString(36).slice(2, 6), createdAt: Date.now(), ...rec }, ...read(name)];
      return write(name, list) ? list[0] : null;
    },
    nextRef
  };
})();

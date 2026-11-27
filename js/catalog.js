// Shared product catalogue store (demo: persisted in this browser's localStorage).
// Used by the public products page and the /admin dashboard.
(function () {
  const KEY = 'dawistet_products_v1';

  const CATEGORIES = {
    thermal: 'Thermal Insulation',
    refractory: 'Refractory Materials',
    acoustic: 'Acoustic Insulation',
    accessories: 'Accessories'
  };

  const DEFAULTS = [
    { cat: 'thermal', name: 'Rockwool', img: 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=900&q=80', spec: 'Mineral wool',
      desc: 'Mineral wool insulation blankets for wrapping boilers, steam vessels, large pipework and hot-air ductwork.',
      uses: 'Boilers · Steam vessels · Hot-air ducts · Ovens · Plant surfaces' },
    { cat: 'thermal', name: 'Ceramic Fibre Blankets', img: 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=80', spec: 'Alumino-silicate',
      desc: 'Lightweight, flexible high-temperature fibre blankets for furnace linings and expansion joints. Standard rolls.',
      uses: 'Furnaces · Kilns · Boilers · Incinerators · Pizza ovens · Exhaust ducts' },
    { cat: 'thermal', name: 'Ceramic Boards', img: 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=900&q=80', spec: 'Rigid board',
      desc: 'Rigid, self-supporting high-temperature ceramic fibre boards with low thermal conductivity and flame resistance.',
      uses: 'Hot-face & backup linings · Boiler doors · Combustion chambers · Heat shields' },
    { cat: 'thermal', name: 'Fibreglass Blankets', img: 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80', spec: 'Glass wool',
      desc: 'Thermal and acoustic fibreglass insulation, offering heat resistance and acoustic absorption across roofs and HVAC ducts.',
      uses: 'Industrial & commercial roofing · HVAC ducts · Wall cavities · Ceilings' },
    { cat: 'thermal', name: 'PE Foam', img: 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=900&q=80', spec: 'Closed-cell',
      desc: 'Closed-cell polyethylene foam pipe insulation for chilled and hot water lines.',
      uses: 'Pipe insulation · Condensation control · Underlay' },
    { cat: 'thermal', name: 'Vermiculite', img: 'https://images.unsplash.com/photo-1574757987642-5755f0839101?auto=format&fit=crop&w=900&q=80', spec: 'Loose-fill',
      desc: 'Exfoliated mineral for low thermal conductivity and lightweight loose-fill insulation.',
      uses: 'Oven & kiln bases · Cryogenic tanks · Chimney linings · Lightweight mixes' },
    { cat: 'thermal', name: 'Roof Ventilators', img: 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80', spec: 'Turbine',
      desc: 'Wind-driven turbine ventilators that pull heat and stale air out of industrial and commercial buildings.',
      uses: 'Warehouses · Factories · Workshops' },
    { cat: 'refractory', name: 'Refractory Fire Bricks', img: 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=900&q=80', spec: '40% alumina',
      desc: 'Dense alumino-silicate fire bricks for lining furnaces, ovens, kilns and fireboxes.',
      uses: 'Pizza ovens · Fireplaces · Boiler fireboxes · Kilns · Incinerators' },
    { cat: 'refractory', name: 'Maxheat K', img: 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=80', spec: '1600°C', hot: true,
      desc: 'High-alumina medium refractory castable rated up to 1600°C for demanding thermal processing linings.',
      uses: 'High-temperature furnaces · Kilns · Incinerators · Heating chambers' },
    { cat: 'refractory', name: 'Maxheat A', img: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=80', spec: '1750°C', hot: true,
      desc: 'Extra-high-temperature refractory castable rated up to 1750°C for severe-duty industrial applications.',
      uses: 'Ultra-high-temp furnaces · Burner blocks · Critical thermal zones' },
    { cat: 'refractory', name: 'Refractory Mortar & Cement', img: 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80', spec: 'Bonding',
      desc: 'Heat-resistant mortar and cement for laying and repairing fire brick linings.',
      uses: 'Brick laying · Joint repair · Patching' },
    { cat: 'refractory', name: 'Fondu Cement', img: 'https://images.unsplash.com/photo-1574757987642-5755f0839101?auto=format&fit=crop&w=900&q=80', spec: 'Calcium aluminate',
      desc: 'Rapid-hardening calcium aluminate cement for heat- and chemical-resistant concrete.',
      uses: 'Fireplaces · Furnace bases · Heat-resistant concrete' },
    { cat: 'refractory', name: 'Perlite', img: 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=900&q=80', spec: 'Expanded',
      desc: 'Expanded volcanic glass for lightweight insulating refractory mixes.',
      uses: 'Insulating castables · Oven domes · Lightweight fill' },
    { cat: 'acoustic', name: 'Acoustic Foam', img: 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80', spec: 'Open-cell',
      desc: 'Sound-absorbing foam panels that cut reverberation and improve speech intelligibility.',
      uses: 'Studios · Plant rooms · Offices · Machine enclosures' },
    { cat: 'acoustic', name: 'Polyethylene Foam', img: 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=80', spec: 'Impact & sound',
      desc: 'Durable foam for impact-noise reduction and vibration damping.',
      uses: 'Floor underlay · Machinery mounts · Partitions' },
    { cat: 'acoustic', name: 'Styrofoam', img: 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=900&q=80', spec: 'EPS / XPS',
      desc: 'Rigid boards for combined thermal and sound control in walls and ceilings — protecting workers from noise-induced hearing loss.',
      uses: 'Walls · Ceilings · Cold rooms' },
    { cat: 'accessories', name: 'Armaflex', img: 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=900&q=80', spec: 'Elastomeric',
      desc: 'Flexible elastomeric insulation for HVAC and refrigeration pipework.',
      uses: 'Chilled water · Refrigeration · HVAC' },
    { cat: 'accessories', name: 'Ceramic Tape & Rope', img: 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=900&q=80', spec: 'High-temp seal',
      desc: 'High-temperature ceramic fibre tape and rope for sealing doors, flanges and joints.',
      uses: 'Oven & boiler doors · Flanges · Expansion joints' },
    { cat: 'accessories', name: 'Gaskets & Gland Packing', img: 'https://images.unsplash.com/photo-1567789884554-0b844b597180?auto=format&fit=crop&w=900&q=80', spec: 'Sealing',
      desc: 'Industrial gaskets and gland packing for pumps, valves and flanged connections.',
      uses: 'Pumps · Valves · Flanges' },
    { cat: 'accessories', name: 'Cladding Sheets', img: 'https://images.unsplash.com/photo-1590496793929-36417d3117de?auto=format&fit=crop&w=900&q=80', spec: 'Aluminium / GI',
      desc: 'Metal cladding to protect and finish insulation on pipework, vessels and ducts.',
      uses: 'Pipework · Vessels · Ducts · Outdoor plant' }
  ].map((p, i) => ({
    id: 'p' + String(i + 1).padStart(3, '0'),
    price: '',
    status: 'published',
    hot: false,
    updatedAt: Date.UTC(2026, 10, 1),
    ...p
  }));

  function read() {
    try {
      const raw = localStorage.getItem(KEY);
      if (raw) return JSON.parse(raw);
    } catch (e) { /* storage unavailable or corrupt — fall back to defaults */ }
    return DEFAULTS.map(p => ({ ...p }));
  }

  function write(list) {
    try {
      localStorage.setItem(KEY, JSON.stringify(list));
      return true;
    } catch (e) {
      return false; // usually quota exceeded from large images
    }
  }

  // Resolve a stored image to a usable src relative to the calling page.
  function imgSrc(p, base = '') {
    if (!p.img) return '';
    return /^(data:|https?:|blob:)/.test(p.img) ? p.img : base + p.img;
  }

  function escape(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  window.Catalog = {
    KEY,
    CATEGORIES,
    all: read,
    published: () => read().filter(p => p.status === 'published'),
    save: write,
    reset: () => { localStorage.removeItem(KEY); return read(); },
    newId: () => 'p' + Date.now().toString(36) + Math.random().toString(36).slice(2, 6),
    imgSrc,
    escape
  };
})();

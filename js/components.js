function ltwWp() {
  const p = typeof window !== 'undefined' && window.LTW_WEB_PREFIX;
  return typeof p === 'string' && p.length ? p : './';
}

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

function escapeHtml(text) {
  return String(text || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function equipmentTypeImageWebUrl(imagePath) {
  let p = String(imagePath ?? '').trim().replace(/^\/+/, '');
  if (!p) return `${ltwWp()}images/imagePath.png`;
  if (/^https?:\/\//i.test(p)) return p;
  if (p.startsWith('images/equipment/')) return `/${p}`;
  if (p.startsWith('images/')) p = p.slice('images/'.length);
  if (p.startsWith('equipment/')) p = p.slice('equipment/'.length);
  return `/images/equipment/${p.replace(/^\/+/, '')}`;
}

class BotaoBonitao extends HTMLElement {
  constructor() {
    super();
    this.properties = {
      textvalue: "TEXT HERE",
      onclick: null
    };
    this.buttonElement = document.createElement('button');
    this.buttonElement.className = "button1";
  }

  static observedAttributes = ["textvalue", "onclick"];

  connectedCallback() {
    if (!this.contains(this.buttonElement)) {
      this.appendChild(this.buttonElement);
    }
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (oldValue === newValue) return;

    if (name === "textvalue") {
      this.properties.textvalue = newValue;
    } else if (name === "onclick") {
      this.properties.onclick = newValue;
    }

    this.render();
  }

  render() {
    this.buttonElement.textContent = this.properties.textvalue;

    this.buttonElement.onclick = () => {
      if (this.properties.onclick) {
        new Function(this.properties.onclick).call(this);
      }
    };
  }
}




class BotaoBonitinho extends HTMLElement {
  constructor() {
    super();
    this.properties = {
      textvalue: "TEXT HERE",
      onclick: null
    };
    this.buttonElement = document.createElement('button');
    this.buttonElement.className = "button2";
  }

  static observedAttributes = ["textvalue", "onclick"];

  connectedCallback() {
    if (!this.contains(this.buttonElement)) {
      this.appendChild(this.buttonElement);
    }
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (oldValue === newValue) return;

    if (name === "textvalue") {
      this.properties.textvalue = newValue;
    } else if (name === "onclick") {
      this.properties.onclick = newValue;
    }

    this.render();
  }

  render() {
    this.buttonElement.textContent = this.properties.textvalue;

    this.buttonElement.onclick = () => {
      if (this.properties.onclick) {
        new Function(this.properties.onclick).call(this);
      }
    };
  }
}

class BackButton extends HTMLElement {
  constructor() {
    super();
    this.properties = {
      textvalue: "Back",
      onclick: null
    };
    this.buttonElement = document.createElement('button');
    this.buttonElement.className = "back-button";
  }

  static observedAttributes = ["textvalue", "onclick"];

  connectedCallback() {

    if (!this.contains(this.buttonElement)) {
      this.appendChild(this.buttonElement);
    }
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (oldValue === newValue) return;

    if (name === "textvalue") {
      this.properties.textvalue = newValue;
    } else if (name === "onclick") {
      this.properties.onclick = newValue;
    }

    this.render();
  }

  render() {
    this.buttonElement.innerHTML = `&larr; ${this.properties.textvalue}`;

  }
}



function ltwEscapeHtmlNavBadge(text) {
  return String(text ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

class Header extends HTMLElement {
  constructor() {
    super();
    this.properties = {
      profilePhoto: "",
      userRole: "",
      userBadge: "",
      options: [],
    };
  }

  static get observedAttributes() {
    return ['profilePhoto', 'userRole', 'userBadge'];
  }

  connectedCallback() {
    this.properties.profilePhoto = this.getAttribute('profilePhoto') || "";
    this.properties.userRole = this.getAttribute('userRole') || "";
    this.properties.userBadge = this.getAttribute('userBadge') || "";
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === 'profilePhoto') {
      this.properties.profilePhoto = newValue || "";
      this.render();
    } else if (name === 'userRole') {
      this.properties.userRole = newValue || "";
      this.render();
    } else if (name === 'userBadge') {
      this.properties.userBadge = newValue || "";
      this.render();
    }
  }

  render() {
    const badgeHtml =
      this.properties.profilePhoto !== '' && this.properties.userBadge
        ? `<span class="site-nav__user-badge">${ltwEscapeHtmlNavBadge(this.properties.userBadge)}</span>`
        : '';

    if (this.properties.profilePhoto !== "") {
      const adminOption = this.properties.userRole === 'admin'
        ? `<a href="./usersOverview.php" class="dropdown-item">Manage Users</a>
           <a href="./adminDashboard.php" class="dropdown-item">View Account Requests</a>
           `
        : '';

      this.innerHTML = `
        <nav class="site-nav" aria-label="Main">
            <a class="site-nav__brand" href="./index.php"><img src="${ltwWp()}images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
            <a href="./index.php#plans" class="site-nav__link site-nav__link--plans">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              <span class="site-nav__link-text">Plans</span>
            </a>
            <a href="./trainersList.php" class="site-nav__link">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              <span class="site-nav__link-text">Trainers</span>
            </a>
            <a href="./groupLessons.php" class="site-nav__link">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span class="site-nav__link-text">Classes</span>
            </a>
            <a href="./equipmentList_pov.php" class="site-nav__link">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5l11 11"></path><path d="M21 21l-1-1"></path><path d="M3 3l1 1"></path><path d="M18 22l4-4"></path><path d="M2 6l4-4"></path><path d="M3 10l7-7"></path><path d="M14 21l7-7"></path></svg>
              <span class="site-nav__link-text">Equipments</span>
            </a>
            ${badgeHtml}
            <div class="user-menu-container">
              <button id="user-menu-btn" class="hamburger-btn" aria-label="User menu">
                <svg viewBox="0 0 24 24" width="32" height="32" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="3" y1="12" x2="21" y2="12"></line>
                  <line x1="3" y1="6" x2="21" y2="6"></line>
                  <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
              </button>
              <div id="user-dropdown" class="user-dropdown hidden">
                <a href="./profile.php" class="dropdown-item">View Profile</a>
                ${adminOption}
                <a href="${ltwWp()}actions/logout_action.php" class="dropdown-item">Logout</a>
              </div>
            </div>
        </nav>
      `;
      this.setupDropdown();
    } else {
      this.innerHTML = `
        <nav class="site-nav" aria-label="Main">
            <a class="site-nav__brand" href="./index.php"><img src="${ltwWp()}images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
            <a href="./index.php#plans" class="site-nav__link site-nav__link--plans">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              <span class="site-nav__link-text">Planos</span>
            </a>
            <a href="./trainersList.php" class="site-nav__link">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              <span class="site-nav__link-text">Trainers</span>
            </a>
            <a href="./groupLessons.php" class="site-nav__link">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span class="site-nav__link-text">Classes</span>
            </a>
            <a href="./equipmentList_pov.php" class="site-nav__link">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5l11 11"></path><path d="M21 21l-1-1"></path><path d="M3 3l1 1"></path><path d="M18 22l4-4"></path><path d="M2 6l4-4"></path><path d="M3 10l7-7"></path><path d="M14 21l7-7"></path></svg>
              <span class="site-nav__link-text">Equipments</span>
            </a>
            ${badgeHtml}
            <a href="./logIn.php" class="site-nav__link site-nav__link--login">
              <svg class="site-nav__link-icon" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
              <span class="site-nav__link-text">Login</span>
            </a>
        </nav>
      `;
    }
  }

  setupDropdown() {
    const btn = this.querySelector('#user-menu-btn');
    const dropdown = this.querySelector('#user-dropdown');

    if (btn && dropdown) {
      btn.addEventListener('click', () => {
        dropdown.classList.toggle('hidden');
      });

      if (!this._documentClickListener) {
        this._documentClickListener = (e) => {
          const currentDropdown = this.querySelector('#user-dropdown');
          const currentBtn = this.querySelector('#user-menu-btn');
          if (currentDropdown && currentBtn && !currentDropdown.contains(e.target) && !currentBtn.contains(e.target)) {
            currentDropdown.classList.add('hidden');
          }
        };
        document.addEventListener('click', this._documentClickListener);
      }
    }
  }
}




class Footer extends HTMLElement {
  constructor() {
    super();
  }

  connectedCallback() {
    this.innerHTML = `
      <footer>
        <p id="trademark">Calibre © Limited</p>
        <p id="about"><a href="./aboutUs.php">About Us</a></p>
        <p id="contact"><a href="./index.php">Contact us</a></p>
      </footer>
    `;
  }
}




class Status extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      status: "available",
    }
  }
  static observedAttributes = ['status'];

  connectedCallback() {
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === "status") {
      this.customProperty.status = newValue;
    }
    this.render();
  }

  render() {
    const rawStatus = (this.customProperty.status ?? '').toString().trim();
    const statusKey = rawStatus.toLowerCase();
    const label = statusKey.length > 0
      ? statusKey.charAt(0).toUpperCase() + statusKey.slice(1)
      : '';

    this.innerHTML = `<p class="status status--${statusKey}">${label}</p>`;
  }
}

class addEquipment extends HTMLElement {
  constructor() {
    super();
    this.zoneId = '';
    this.zoneName = '';
  }

  static get observedAttributes() {
    return ['zone-id', 'zone-name', 'types-json'];
  }

  connectedCallback() {
    if (this.dataset.initialized === 'true') return;
    this.dataset.initialized = 'true';
    this.zoneId = this.getAttribute('zone-id') || '';
    this.zoneName = this.getAttribute('zone-name') || '';
    this.render();
    this.querySelector('.add-equipment__open')?.addEventListener('click', () => this.openDialog());
    this.querySelector('.add-equipment__form')?.addEventListener('submit', (e) => this.onSubmit(e));
    this.querySelector('.add-equipment__cancel')?.addEventListener('click', () => this.closeDialog());
  }

  attributeChangedCallback(name, _oldValue, newValue) {
    if (name === 'zone-id') this.zoneId = newValue || '';
    if (name === 'zone-name') this.zoneName = newValue || '';
  }

  getEquipmentTypes() {
    const raw = this.getAttribute('types-json');
    if (!raw) return [];
    try {
      const types = JSON.parse(raw);
      return Array.isArray(types) ? types : [];
    } catch {
      return [];
    }
  }

  todayIso() {
    const d = new Date();
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  }

  escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  render() {
    const types = this.getEquipmentTypes();
    const today = this.todayIso();
    const typeOptions = types.length === 0
      ? '<option value="">No types for this zone</option>'
      : types.map((t) => `<option value="${Number(t.id)}">${this.escapeHtml(t.name)}</option>`).join('');

    this.innerHTML = `
      <div class="add-equipment">
        <button type="button" class="add-equipment__open button1">Add equipment</button>
        <dialog class="add-equipment__dialog">
          <form class="add-equipment__form" method="dialog">
            <h3 class="add-equipment__title">Add equipment — ${this.escapeHtml(this.zoneName)}</h3>
            <p class="add-equipment__error" hidden></p>
            <label class="add-equipment__field">
              <span>Type</span>
              <select name="equipment_type_id" required ${types.length === 0 ? 'disabled' : ''}>
                ${typeOptions}
              </select>
            </label>
            <label class="add-equipment__field">
              <span>Status</span>
              <select name="status" required>
                <option value="available">Available</option>
                <option value="broken">Broken</option>
              </select>
            </label>
            <label class="add-equipment__field">
              <span>Purchased</span>
              <input type="date" name="purchased_at" required value="${today}" max="${today}" />
            </label>
            <div class="add-equipment__actions">
              <button type="button" class="add-equipment__cancel button1">Cancel</button>
              <button type="submit" class="add-equipment__submit button1" ${types.length === 0 ? 'disabled' : ''}>Save</button>
            </div>
          </form>
        </dialog>
      </div>
    `;
  }

  openDialog() {
    const dialog = this.querySelector('.add-equipment__dialog');
    const err = this.querySelector('.add-equipment__error');
    if (err) {
      err.hidden = true;
      err.textContent = '';
    }
    dialog?.showModal();
  }

  closeDialog() {
    this.querySelector('.add-equipment__dialog')?.close();
  }

  setError(message) {
    const err = this.querySelector('.add-equipment__error');
    if (!err) return;
    err.textContent = message;
    err.hidden = !message;
  }

  appendInfoCard(item) {
    const container = document.querySelector(
      `.section-cards[data-zone-id="${CSS.escape(this.zoneId)}"]`
    );
    if (!container) return;

    const type = item.type || {};
    const card = document.createElement('c-info-card');
    const purchased = item.purchased_at ? String(item.purchased_at).slice(0, 10) : this.todayIso();

    card.setAttribute('mode', 'admin');
    if (item.id != null && Number(item.id) > 0) {
      card.setAttribute('item-id', String(item.id));
    }
    card.setAttribute('img', equipmentTypeImageWebUrl(type.image_path ?? ''));
    card.setAttribute('alt', type.image_alt || 'equipment');
    card.setAttribute('title', type.name || '');
    card.setAttribute('status', item.status || 'available');
    card.setAttribute('description', type.description || '');
    card.setAttribute('purchasedDate', purchased);
    container.appendChild(card);
  }

  async onSubmit(e) {
    e.preventDefault();
    this.setError('');

    const form = e.target;
    const equipmentTypeId = Number(form.equipment_type_id.value);
    const status = form.status.value;
    const purchasedAt = form.purchased_at.value;

    if (!equipmentTypeId || !this.zoneId) {
      this.setError('Select a type and zone.');
      return;
    }

    const today = this.todayIso();
    if (purchasedAt && purchasedAt > today) {
      this.setError('A data de compra não pode ser posterior à data atual.');
      return;
    }

    const submitBtn = form.querySelector('.add-equipment__submit');
    if (submitBtn) submitBtn.disabled = true;

    try {
      const response = await fetch(`${ltwWp()}api/equipment_add_item.php`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': getCsrfToken()
        },
        body: JSON.stringify({
          zone_id: Number(this.zoneId),
          equipment_type_id: equipmentTypeId,
          status,
          purchased_at: purchasedAt,
          client_timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
        }),
      });

      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        this.setError(data.error || 'Could not add equipment.');
        return;
      }

      if (data.item) this.appendInfoCard(data.item);
      this.closeDialog();
    } catch {
      this.setError('Network error. Try again.');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  }
}

class addCustomEquipment extends HTMLElement {
  static get observedAttributes() {
    return ['zones-json'];
  }

  connectedCallback() {
    if (this.dataset.initialized === 'true') return;
    this.dataset.initialized = 'true';
    this.render();
    this.bind();
  }

  attributeChangedCallback(name) {
    if (name !== 'zones-json' || this.dataset.initialized !== 'true') return;
    this.render();
    this.bind();
  }

  bind() {
    this.querySelector('.add-custom-equipment__open')?.addEventListener('click', () => this.openDialog());
    this.querySelector('.add-custom-equipment__form')?.addEventListener('submit', (e) => this.onSubmit(e));
    this.querySelector('.add-custom-equipment__cancel')?.addEventListener('click', () => this.closeDialog());
  }

  getEquipmentZones() {
    const raw = this.getAttribute('zones-json');
    if (!raw) return [];
    try {
      const zones = JSON.parse(raw);
      return Array.isArray(zones) ? zones : [];
    } catch {
      return [];
    }
  }

  escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  render() {
    const zones = this.getEquipmentZones();
    const zoneOptions = zones.length === 0
      ? '<option value="">No zones</option>'
      : zones
        .filter((z) => z && Number(z.id) > 0)
        .map((z) => `<option value="${Number(z.id)}">${this.escapeHtml(z.name ?? '')}</option>`)
        .join('');

    this.innerHTML = `
      <div class="add-custom-equipment">
        <button type="button" class="add-custom-equipment__open button1">Add equipment type</button>
        <dialog class="add-custom-equipment__dialog">
          <form class="add-custom-equipment__form" method="dialog">
            <h3 class="add-custom-equipment__title">New equipment type</h3>
            <p class="add-custom-equipment__error" hidden></p>
            <label class="add-custom-equipment__field">
              <span>Zone</span>
              <select name="zone_id" required ${zones.length === 0 ? 'disabled' : ''}>
                <option value="">Select a zone</option>
                ${zoneOptions}
              </select>
            </label>
            <label class="add-custom-equipment__field">
              <span>Name</span>
              <input type="text" name="name" required maxlength="200" autocomplete="off" />
            </label>
            <label class="add-custom-equipment__field">
              <span>Description</span>
              <textarea name="description" rows="3" maxlength="2000"></textarea>
            </label>
            <label class="add-custom-equipment__field">
              <span>Image (optional)</span>
              <input type="file" name="equipment_image" class="form-file-input" accept="image/png,image/jpeg,image/gif" />
            </label>
            <label class="add-custom-equipment__field">
              <span>Image alt</span>
              <input type="text" name="image_alt" maxlength="200" />
            </label>
            <div class="add-custom-equipment__actions">
              <button type="button" class="add-custom-equipment__cancel button1">Cancel</button>
              <button type="submit" class="add-custom-equipment__submit button1" ${zones.length === 0 ? 'disabled' : ''}>Save</button>
            </div>
          </form>
        </dialog>
      </div>
    `;
  }

  openDialog() {
    const dialog = this.querySelector('.add-custom-equipment__dialog');
    const err = this.querySelector('.add-custom-equipment__error');
    if (err) {
      err.hidden = true;
      err.textContent = '';
    }
    dialog?.showModal();
  }

  closeDialog() {
    this.querySelector('.add-custom-equipment__dialog')?.close();
  }

  setError(message) {
    const err = this.querySelector('.add-custom-equipment__error');
    if (!err) return;
    err.textContent = message;
    err.hidden = !message;
  }

  async onSubmit(e) {
    e.preventDefault();
    this.setError('');

    const form = e.target;
    const zoneId = Number(form.zone_id.value);
    const name = (form.name.value || '').trim();
    const description = (form.description.value || '').trim();
    const imageAlt = (form.image_alt.value || '').trim();

    if (!zoneId) {
      this.setError('Select a zone.');
      return;
    }
    if (!name) {
      this.setError('Name is required.');
      return;
    }

    const submitBtn = form.querySelector('.add-custom-equipment__submit');
    if (submitBtn) submitBtn.disabled = true;

    try {
      const formData = new FormData();
      formData.append('zone_id', String(zoneId));
      formData.append('name', name);
      formData.append('description', description);
      formData.append('image_alt', imageAlt);
      const imageInput = form.querySelector('input[name="equipment_image"]');
      const imageFile = imageInput && imageInput.files && imageInput.files[0];
      if (imageFile) {
        formData.append('equipment_image', imageFile);
      }

      const response = await fetch(`${ltwWp()}api/equipment_add_custom_item.php`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'X-CSRF-Token': getCsrfToken()
        },
        body: formData,
      });

      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        this.setError(data.error || 'Could not create equipment type.');
        return;
      }

      this.closeDialog();
      window.location.reload();
    } catch {
      this.setError('Network error. Try again.');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  }
}



class InfoCard extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      img: `${ltwWp()}images/imagePath.png`,
      alt: "image description",
      title: "Title",
      status: "Reserved",
      description: "description description description",
      purchaseddate: "2030/05/31"
    };
  }

  static get observedAttributes() {
    return [
      'img', 'alt', 'title', 'status', 'description', 'purchaseddate',
      'item-id', 'mode', 'can-reserve', 'reserved-by-other',
      'profile-href', 'profile-label',
    ];
  }

  parseItemId() {
    const raw = this.getAttribute('item-id');
    if (raw == null || String(raw).trim() === '') return null;
    const n = Number(raw);
    return Number.isFinite(n) && n > 0 ? n : null;
  }

  isReserveMode() {
    return (this.getAttribute('mode') || '').toLowerCase() === 'reserve';
  }

  isAdminMode() {
    return (this.getAttribute('mode') || '').toLowerCase() === 'admin';
  }

  canReserve() {
    const raw = (this.getAttribute('can-reserve') || '').toLowerCase();
    return raw === 'true' || raw === '1';
  }

  reservedByOther() {
    const raw = (this.getAttribute('reserved-by-other') || '').toLowerCase();
    return raw === 'true' || raw === '1';
  }

  escapeAttr(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/"/g, '&quot;');
  }

  buildProfileBackActions() {
    const href = (this.getAttribute('profile-href') || '').trim();
    if (!href) return '';
    const rawLabel = this.getAttribute('profile-label');
    const label = (rawLabel != null && String(rawLabel).trim() !== '')
      ? String(rawLabel).trim()
      : 'View profile';
    return `
                  <div class="flip-card__actions flip-card__actions--profile">
                    <a class="button1 flip-card__profile-link" href="${this.escapeAttr(href)}">${this.escapeAttr(label)}</a>
                  </div>`;
  }

  buildMarkup() {
    const p = this.customProperty;
    const itemId = this.parseItemId();
    const adminMode = this.isAdminMode() && itemId !== null;
    const reserveMode = this.isReserveMode() && itemId !== null;
    const status = String(p.status || '').toLowerCase();

    const adminBack = adminMode
      ? `<button type="button" class="flip-card__delete" aria-label="Remove equipment" title="Remove">×</button>`
      : '';
    const adminDialog = adminMode
      ? `<dialog class="flip-card__delete-dialog">
           <p class="flip-card__delete-prompt">Remove this equipment from the list?</p>
           <p class="flip-card__delete-error" hidden></p>
           <div class="flip-card__delete-actions">
             <button type="button" class="flip-card__delete-cancel button1">Cancel</button>
             <button type="button" class="flip-card__delete-confirm button1">Remove</button>
           </div>
         </dialog>`
      : '';

    let reserveActions = '';
    let reserveDialogs = '';
    if (reserveMode) {
      if (this.canReserve() && status !== 'broken') {
        reserveActions = `<button type="button" class="flip-card__action flip-card__reserve button1">Reserve</button>`;
        reserveDialogs += `
          <dialog class="flip-card__reserve-dialog">
            <form class="flip-card__reserve-form" method="dialog">
              <h3 class="flip-card__reserve-title">Reserve ${this.escapeAttr(p.title)}</h3>
              <p class="flip-card__reserve-error" hidden></p>
              <label class="flip-card__reserve-field">
                <span>Starts at</span>
                <input type="datetime-local" name="starts_at" required />
              </label>
              <label class="flip-card__reserve-field">
                <span>Ends at</span>
                <input type="datetime-local" name="ends_at" required />
              </label>
              <div class="flip-card__reserve-actions">
                <button type="button" class="flip-card__reserve-cancel button1">Cancel</button>
                <button type="submit" class="flip-card__reserve-submit button1">Reserve</button>
              </div>
            </form>
          </dialog>`;
      } else if (this.canReserve() && status === 'broken') {
        reserveActions = `<button type="button" class="flip-card__action button1" disabled>Out of service</button>`;
      }
    }

    const showsPurchased = adminMode || reserveMode;
    const wrapperClasses = ['flip-card'];
    if (adminMode) wrapperClasses.push('flip-card--admin');
    if (reserveMode) wrapperClasses.push('flip-card--reserve');

    let adminStatusBlock = '';
    if (adminMode) {
      const operationalStatus = status === 'broken' ? 'broken' : 'available';
      adminStatusBlock = `
                  <p class="flip-card__admin-status-error" hidden></p>
                  <label class="flip-card__admin-status-field">
                    <span>Status</span>
                    <select class="flip-card__admin-status-select" name="equipment_status">
                      <option value="available"${operationalStatus === 'available' ? ' selected' : ''}>Available</option>
                      <option value="broken"${operationalStatus === 'broken' ? ' selected' : ''}>Broken</option>
                    </select>
                  </label>`;
    }

    return `
      <article class="${wrapperClasses.join(' ')}">
          <div class="flip-card-inner">
              <div class="flip-card-front">
                  <img src="${this.escapeAttr(p.img)}" alt="${this.escapeAttr(p.alt)}" />
                  <p class="title">${this.escapeAttr(p.title)}</p>
                  <c-status status="${this.escapeAttr(p.status)}"></c-status>
              </div>
              <div class="flip-card-back">
                  ${adminBack}
                  <p class="title">${this.escapeAttr(p.title)}</p>
                  <p class="description">
                      ${this.escapeAttr(p.description)}
                  </p>
                  ${this.buildProfileBackActions()}
                  ${showsPurchased ? `<p class="purchase-date"><strong>Purchased:</strong> ${this.escapeAttr(p.purchaseddate)}</p>` : ''}
                  ${adminStatusBlock}
                  ${reserveActions ? `<div class="flip-card__actions">${reserveActions}</div>` : ''}
              </div>
          </div>
          ${adminDialog}
          ${reserveDialogs}
      </article>
    `;
  }

  bindDeleteUi() {
    const delBtn = this.querySelector('.flip-card__delete');
    const dialog = this.querySelector('.flip-card__delete-dialog');
    const cancel = this.querySelector('.flip-card__delete-cancel');
    const confirm = this.querySelector('.flip-card__delete-confirm');
    if (!delBtn || !dialog || !cancel || !confirm) return;

    const errEl = this.querySelector('.flip-card__delete-error');
    const setErr = (msg) => {
      if (!errEl) return;
      errEl.textContent = msg || '';
      errEl.hidden = !msg;
    };

    delBtn.onclick = (e) => {
      e.stopPropagation();
      setErr('');
      dialog.showModal();
    };
    cancel.onclick = () => {
      setErr('');
      dialog.close();
    };
    confirm.onclick = async () => {
      const id = this.parseItemId();
      if (id == null) return;
      setErr('');
      confirm.disabled = true;
      try {
        const res = await fetch(`${ltwWp()}api/equipment_delete_item.php`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': getCsrfToken()
          },
          body: JSON.stringify({ item_id: id }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          setErr(data.error || 'Could not remove equipment.');
          return;
        }
        dialog.close();
        this.remove();
      } catch {
        setErr('Network error. Try again.');
      } finally {
        confirm.disabled = false;
      }
    };
  }

  bindAdminStatusUi() {
    const select = this.querySelector('.flip-card__admin-status-select');
    if (!select) return;

    const errEl = this.querySelector('.flip-card__admin-status-error');
    const setErr = (msg) => {
      if (!errEl) return;
      errEl.textContent = msg || '';
      errEl.hidden = !msg;
    };

    const operationalStatus = () => {
      const s = String(this.customProperty.status || '').toLowerCase();
      return s === 'broken' ? 'broken' : 'available';
    };

    select.addEventListener('change', async (e) => {
      e.stopPropagation();
      const previous = operationalStatus();
      const next = select.value;
      if (next === previous) {
        return;
      }

      const id = this.parseItemId();
      if (id == null) return;

      const action = next === 'broken' ? 'mark_broken' : 'mark_available';
      setErr('');
      select.disabled = true;
      try {
        const res = await fetch(`${ltwWp()}api/equipment_admin_item_status.php`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': getCsrfToken()
          },
          body: JSON.stringify({ item_id: id, action }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          select.value = previous;
          setErr(data.error || 'Could not update equipment status.');
          return;
        }
        const updated = String(data.status || next).toLowerCase();
        this.setAttribute('status', updated);
      } catch {
        select.value = previous;
        setErr('Network error. Try again.');
      } finally {
        select.disabled = false;
      }
    });

    select.addEventListener('click', (e) => e.stopPropagation());
  }

  bindReserveUi() {
    const reserveBtn = this.querySelector('.flip-card__reserve');
    const dialog = this.querySelector('.flip-card__reserve-dialog');
    if (reserveBtn && dialog) {
      const form = this.querySelector('.flip-card__reserve-form');
      const cancelBtn = this.querySelector('.flip-card__reserve-cancel');
      const errEl = this.querySelector('.flip-card__reserve-error');
      const submitBtn = this.querySelector('.flip-card__reserve-submit');
      const startInput = form?.querySelector('input[name="starts_at"]');
      const endInput = form?.querySelector('input[name="ends_at"]');

      const setErr = (msg) => {
        if (!errEl) return;
        errEl.textContent = msg || '';
        errEl.hidden = !msg;
      };

      reserveBtn.onclick = (e) => {
        e.stopPropagation();
        setErr('');
        const now = new Date();
        now.setSeconds(0, 0);
        const minutes = now.getMinutes();
        const roundedMinutes = Math.ceil((minutes + 1) / 15) * 15;
        const start = new Date(now);
        start.setMinutes(roundedMinutes);
        const end = new Date(start.getTime() + 60 * 60 * 1000);
        if (startInput) {
          startInput.value = InfoCard.toLocalDateTime(start);
          startInput.min = InfoCard.toLocalDateTime(new Date());
        }
        if (endInput) {
          endInput.value = InfoCard.toLocalDateTime(end);
        }
        dialog.showModal();
      };

      cancelBtn?.addEventListener('click', () => {
        setErr('');
        dialog.close();
      });

      form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        setErr('');
        const itemId = this.parseItemId();
        if (itemId == null) return;
        const startsAt = startInput?.value || '';
        const endsAt = endInput?.value || '';
        if (!startsAt || !endsAt) {
          setErr('Please choose a start and end time.');
          return;
        }
        if (new Date(endsAt) <= new Date(startsAt)) {
          setErr('End time must be after start time.');
          return;
        }
        if (submitBtn) submitBtn.disabled = true;
        try {
          const res = await fetch(`${ltwWp()}api/equipment_reservation_create.php`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': getCsrfToken()
            },
            body: JSON.stringify({
              item_id: itemId,
              starts_at: startsAt,
              ends_at: endsAt,
            }),
          });
          const data = await res.json().catch(() => ({}));
          if (!res.ok) {
            setErr(data.error || 'Could not reserve this equipment.');
            return;
          }
          dialog.close();
          window.location.reload();
        } catch {
          setErr('Network error. Try again.');
        } finally {
          if (submitBtn) submitBtn.disabled = false;
        }
      });
    }
  }

  static toLocalDateTime(date) {
    const pad = (n) => String(n).padStart(2, '0');
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
  }

  render() {
    this.innerHTML = this.buildMarkup();
    this.bindDeleteUi();
    this.bindAdminStatusUi();
    this.bindReserveUi();
  }

  connectedCallback() {
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (oldValue === newValue) return;
    if (name === "img") {
      this.customProperty.img = newValue;
    } else if (name === "alt") {
      this.customProperty.alt = newValue;
    } else if (name === "title") {
      this.customProperty.title = newValue;
    } else if (name === "status") {
      this.customProperty.status = newValue;
    } else if (name === "description") {
      this.customProperty.description = newValue;
    } else if (name === "purchaseddate") {
      this.customProperty.purchaseddate = newValue;
    }
    this.render();
  }
}

class ClassSection extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      img: `${ltwWp()}images/imagePath.png`,
      alt: "this is an image",
      title: "Lesson",
      description: "description description description",
      buttontext: "default",
      onclick: null,
    }
  }

  static get observedAttributes() {
    return ['img', 'alt', 'title', 'description', 'buttontext', 'onclick'];
  }

  connectedCallback() {
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === 'img') {
      this.customProperty.img = newValue;
    }
    else if (name === 'alt') {
      this.customProperty.alt = newValue;
    }
    else if (name === 'title') {
      this.customProperty.title = newValue;
    }
    else if (name === 'description') {
      this.customProperty.description = newValue;
    }
    else if (name === 'buttontext') {
      this.customProperty.buttontext = newValue;
    }
    else if (name === 'onclick') {
      this.customProperty.onclick = newValue;
    }
    this.render()
  }

  render() {
    this.innerHTML = `<section class="class-section">
            <div class="class-section-img-div">
                <img src="${escapeHtml(this.customProperty.img)}" alt="${escapeHtml(this.customProperty.alt)}">
            </div>
            <div class="class-section-text">
                <h1>${escapeHtml(this.customProperty.title)}</h1>
                <p>${escapeHtml(this.customProperty.description)}</p>
            </div>
            <c-button1 class="class-section-button" textvalue="${escapeHtml(this.customProperty.buttontext)}" onclick="${escapeHtml(this.customProperty.onclick)}"></c-button1>
        </section>`
  }

}

class DayTimeline extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      lessonsdata: "[]",
      starthour: "8",
      endhour: "22",
      startdate: ""
    };
  }

  static get observedAttributes() {
    return ['lessonsdata', 'starthour', 'endhour', 'startdate'];
  }

  connectedCallback() {
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === 'lessonsdata') {
      this.customProperty.lessonsdata = newValue;
    }
    else if (name === 'starthour') {
      this.customProperty.starthour = newValue;
    }
    else if (name === 'endhour') {
      this.customProperty.endhour = newValue;
    }
    else if (name === 'startdate') {
      this.customProperty.startdate = newValue;
    }
    this.render();
  }

  timeToFraction(timeString) {
    const parts = timeString.split(':');
    const hours = parseInt(parts[0], 10);
    const minutes = parseInt(parts[1], 10);
    return hours + (minutes / 60);
  }

  render() {
    let lessons = [];
    try {
      lessons = JSON.parse(this.customProperty.lessonsdata || "[]");
    } catch (e) {
      console.error("Invalid JSON string passed to lessonsdata attribute:", e);
    }

    const startH = parseInt(this.customProperty.starthour, 10) || 8;
    const endH = parseInt(this.customProperty.endhour, 10) || 22;
    const totalHours = endH - startH;
    const totalColumns = totalHours * 4;

    const baseDateStr = this.customProperty.startdate || new Date().toISOString().split('T')[0];
    const baseDate = new Date(baseDateStr.replace(/-/g, '/'));

    const weekdayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    const daysOfWeek = [];
    for (let i = 0; i < 7; i++) {
      const nextDate = new Date(baseDate);
      nextDate.setDate(baseDate.getDate() + i);
      daysOfWeek.push(weekdayNames[nextDate.getDay()]);
    }

    let innerHtml = `
      <div class="timeline-wrapper">
        <div class="timeline-header-row">
          <div class="timeline-legend-space"></div>
          <div class="timeline-axis">
    `;

    for (let h = startH; h <= endH; h++) {
      innerHtml += `<span>${h.toString().padStart(2, '0')}:00</span>`;
    }

    innerHtml += `
          </div>
        </div>
        <div class="timeline-main-grid">
          <div class="timeline-sidebar">
    `;

    daysOfWeek.forEach(day => {
      innerHtml += `<div class="timeline-day-label">${day}</div>`;
    });

    innerHtml += `
          </div>
          <div class="timeline-container" style="grid-template-columns: repeat(${totalColumns}, 1fr);">
    `;

    for (let h = startH; h < endH; h++) {
      const colStart = ((h - startH) * 4) + 1;
      innerHtml += `
        <div class="timeline-hour-line" style="grid-column: ${colStart}; grid-row: 1 / span 7;"></div>
      `;
    }

    lessons.forEach(lesson => {
      const parts = lesson.starts_at.split(' ');
      const datePart = parts[0];
      const timePart = parts[1] || lesson.starts_at;
      const endPart = lesson.ends_at.split(' ')[1] || lesson.ends_at;

      const startFrac = this.timeToFraction(timePart);
      const endFrac = this.timeToFraction(endPart);

      if (startFrac >= startH && endFrac <= endH) {
        const startColumn = Math.round((startFrac - startH) * 4) + 1;
        const columnSpan = Math.round((endFrac - startFrac) * 4);

        const currentLessonDate = new Date(datePart.replace(/-/g, '/'));
        const diffTime = currentLessonDate - baseDate;
        const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));
        const gridRow = diffDays + 1;

        if (gridRow >= 1 && gridRow <= 7) {
          innerHtml += `
            <a class="lesson-node" href="lesson.php?lesson=${encodeURIComponent(lesson.id)}" style="grid-column: ${startColumn} / span ${columnSpan}; grid-row: ${gridRow};">
              <strong>${escapeHtml(lesson.type)}</strong>
              <span>${escapeHtml(lesson.title)}</span>
            </a>
          `;
        }
      }
    });

    innerHtml += `
          </div>
        </div>
      </div>
    `;

    this.innerHTML = innerHtml;
  }
}

class WeekCalendar extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      lessonsdata: "[]",
      starthour: "8",
      endhour: "22",
      startdate: ""
    };
  }

  static get observedAttributes() {
    return ['lessonsdata', 'starthour', 'endhour', 'startdate'];
  }

  connectedCallback() {
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name in this.customProperty) {
      this.customProperty[name] = newValue;
    }
    this.render();
  }

  render() {
    let lessons = [];
    try {
      lessons = JSON.parse(this.customProperty.lessonsdata || "[]");
    } catch (e) {
      console.error("Invalid JSON for lessonsdata:", e);
    }

    const startH = parseInt(this.customProperty.starthour, 10) || 8;
    const endH = parseInt(this.customProperty.endhour, 10) || 22;
    const totalRows = endH - startH;

    const baseDateStr = this.customProperty.startdate || new Date().toISOString().split('T')[0];
    const baseDate = new Date(baseDateStr.replace(/-/g, '/'));

    const WEEKDAY_SHORT = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    const days = [];
    for (let i = 0; i < 7; i++) {
      const d = new Date(baseDate);
      d.setDate(baseDate.getDate() + i);
      days.push({ short: WEEKDAY_SHORT[d.getDay()] });
    }

    let headerHtml = `<div class="wc-header"><div class="wc-header-corner"></div>`;
    days.forEach(d => {
      headerHtml += `<div class="wc-day-header"><span class="wc-day-num">${d.short}</span></div>`;
    });
    headerHtml += `</div>`;

    let timeAxisHtml = `<div class="wc-time-axis" style="grid-template-rows: repeat(${totalRows}, 48px);">`;
    for (let h = startH; h < endH; h++) {
      timeAxisHtml += `<div class="wc-time-label">${String(h).padStart(2, '0')}:00</div>`;
    }
    timeAxisHtml += `</div>`;

    let gridHtml = `<div class="wc-grid" style="grid-template-rows: repeat(${totalRows}, 48px);">`;

    for (let h = startH; h < endH; h++) {
      gridHtml += `<div class="wc-hour-line" style="grid-row: ${(h - startH) + 1};"></div>`;
    }

    for (let col = 2; col <= 7; col++) {
      gridHtml += `<div class="wc-col-line" style="grid-column: ${col}; grid-row: 1 / span ${totalRows};"></div>`;
    }

    lessons.forEach(lesson => {
      const startParts = lesson.starts_at.split(' ');
      const endParts = lesson.ends_at.split(' ');
      const datePart = startParts[0];
      const startHour = parseInt((startParts[1] || '').split(':')[0], 10);
      const endHour = parseInt((endParts[1] || '').split(':')[0], 10);

      if (isNaN(startHour) || isNaN(endHour)) return;
      if (startHour < startH || endHour > endH) return;

      const diffDays = Math.round((new Date(datePart.replace(/-/g, '/')) - baseDate) / 86400000);
      if (diffDays < 0 || diffDays > 6) return;

      const statusClass = lesson.status !== 'scheduled' ? ` wc-lesson--${lesson.status}` : '';

      const escapedTitle = escapeHtml(lesson.title);
      const escapedShort = escapeHtml(lesson.short);
      const escapedMeta = [
        lesson.title,
        lesson.kind === 'group' && lesson.capacity ? `cap. ${lesson.capacity}` : null,
        lesson.location || null
      ].filter(Boolean).map(escapeHtml).join(' · ');

      gridHtml += `
          <a class="wc-lesson${statusClass}" href="lesson.php?lesson=${encodeURIComponent(lesson.id)}"
            style="grid-column: ${diffDays + 1}; grid-row: ${(startHour - startH) + 1} / span ${Math.max(1, endHour - startHour)};"
            title="${escapedTitle}${escapedMeta ? ' — ' + escapedMeta : ''}">
            <strong>${escapedShort}</strong>
            ${escapedMeta ? `<span>${escapedMeta}</span>` : ''}
          </a>`;
    });

    gridHtml += `</div>`;

    this.innerHTML = `
      <div class="wc-wrapper">
        ${headerHtml}
        <div class="wc-body">
          ${timeAxisHtml}
          ${gridHtml}
        </div>
      </div>`;
  }
}



class MyReservations extends HTMLElement {
  static get observedAttributes() {
    return ['max', 'reservations-json'];
  }

  connectedCallback() {
    if (this.dataset.initialized === 'true') return;
    this.dataset.initialized = 'true';
    this.render();
    this.bind();
  }

  attributeChangedCallback() {
    if (this.dataset.initialized !== 'true') return;
    this.render();
    this.bind();
  }

  escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  getReservations() {
    const raw = this.getAttribute('reservations-json');
    if (!raw) return [];
    try {
      const list = JSON.parse(raw);
      return Array.isArray(list) ? list : [];
    } catch {
      return [];
    }
  }

  getMax() {
    const n = Number(this.getAttribute('max'));
    return Number.isFinite(n) && n > 0 ? n : 0;
  }

  formatRange(startsAt, endsAt) {
    const start = this.parseDate(startsAt);
    const end = this.parseDate(endsAt);
    if (!start || !end) {
      return `${this.escapeHtml(startsAt)} → ${this.escapeHtml(endsAt)}`;
    }
    const dateFmt = new Intl.DateTimeFormat(undefined, {
      year: 'numeric', month: 'short', day: '2-digit',
      hour: '2-digit', minute: '2-digit',
    });
    const endFmt = new Intl.DateTimeFormat(undefined, {
      hour: '2-digit', minute: '2-digit',
    });
    const sameDay = start.getFullYear() === end.getFullYear()
      && start.getMonth() === end.getMonth()
      && start.getDate() === end.getDate();
    return sameDay
      ? `${dateFmt.format(start)} – ${endFmt.format(end)}`
      : `${dateFmt.format(start)} → ${dateFmt.format(end)}`;
  }

  parseDate(value) {
    if (!value) return null;
    const iso = String(value).replace(' ', 'T');
    const d = new Date(iso);
    return Number.isNaN(d.getTime()) ? null : d;
  }

  computeState(reservation) {
    const now = new Date();
    const start = this.parseDate(reservation.starts_at);
    const end = this.parseDate(reservation.ends_at);
    if (!start || !end) return { label: '', key: '' };
    if (now < start) return { label: 'Upcoming', key: 'upcoming' };
    if (now >= start && now < end) return { label: 'In progress', key: 'now' };
    return { label: 'Past', key: 'past' };
  }

  render() {
    const reservations = this.getReservations()
      .slice()
      .sort((a, b) => String(a.starts_at).localeCompare(String(b.starts_at)));
    const max = this.getMax();
    const active = reservations.filter((r) => !r.cancelled_at);
    const count = active.length;

    const items = active.length === 0
      ? `<li class="my-reservations__empty">No active equipment reservations.</li>`
      : active.map((r) => {
        const type = r.type || {};
        const name = this.escapeHtml(type.name || 'Equipment');
        const range = this.formatRange(r.starts_at, r.ends_at);
        const state = this.computeState(r);
        const resId = Number(r.id);
        const idAttr = Number.isFinite(resId) && resId > 0 ? resId : '';
        return `
            <li class="my-reservations__item" data-reservation-id="${this.escapeHtml(String(idAttr))}">
              <div class="my-reservations__info">
                <p class="my-reservations__name">${name}</p>
                <p class="my-reservations__range">${this.escapeHtml(range)}</p>
                ${state.label ? `<span class="my-reservations__state my-reservations__state--${this.escapeHtml(state.key)}">${this.escapeHtml(state.label)}</span>` : ''}
              </div>
              <button type="button" class="my-reservations__cancel button1" ${idAttr === '' ? 'disabled' : ''}>Cancel</button>
              <p class="my-reservations__error" hidden></p>
            </li>
          `;
      }).join('');

    const counter = max > 0
      ? `<span class="my-reservations__counter">${count} / ${max} active</span>`
      : '';

    this.innerHTML = `
      <section class="my-reservations">
        <header class="my-reservations__header">
          <h2 class="my-reservations__title">My equipment reservations</h2>
          ${counter}
        </header>
        <ul class="my-reservations__list">
          ${items}
        </ul>
      </section>
    `;
  }

  bind() {
    this.querySelectorAll('.my-reservations__item').forEach((li) => {
      const btn = li.querySelector('.my-reservations__cancel');
      const errEl = li.querySelector('.my-reservations__error');
      const setErr = (msg) => {
        if (!errEl) return;
        errEl.textContent = msg || '';
        errEl.hidden = !msg;
      };
      if (!btn) return;
      btn.addEventListener('click', async () => {
        const id = Number(li.dataset.reservationId);
        if (!Number.isFinite(id) || id <= 0) return;
        setErr('');
        btn.disabled = true;
        try {
          const res = await fetch(`${ltwWp()}api/equipment_reservation_cancel.php`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': getCsrfToken()
            },
            body: JSON.stringify({ reservation_id: id }),
          });
          const data = await res.json().catch(() => ({}));
          if (!res.ok) {
            setErr(data.error || 'Could not cancel reservation.');
            return;
          }
          window.location.reload();
        } catch {
          setErr('Network error. Try again.');
        } finally {
          btn.disabled = false;
        }
      });
    });
  }
}


customElements.define("c-button1", BotaoBonitao);
customElements.define('c-back-button', BackButton);
customElements.define("c-button2", BotaoBonitinho);
customElements.define("c-header", Header);
customElements.define("c-footer", Footer);
customElements.define("c-status", Status);
customElements.define("c-info-card", InfoCard);
customElements.define("c-class-section", ClassSection);
customElements.define('c-day-timeline', DayTimeline);
customElements.define('c-week-calendar', WeekCalendar);
customElements.define("c-add-equipment", addEquipment);
customElements.define("c-add-custom-equipment", addCustomEquipment);
customElements.define("c-my-reservations", MyReservations);

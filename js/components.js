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




class Header extends HTMLElement {
  constructor() {
    super();
    this.properties = {
      profilePhoto: "",
      userRole: "",
      options: [],
    };
  }

  static get observedAttributes() {
    return ['profilePhoto', 'userRole'];
  }

  connectedCallback() {
    this.properties.profilePhoto = this.getAttribute('profilePhoto') || "";
    this.properties.userRole = this.getAttribute('userRole') || "";
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === 'profilePhoto') {
      this.properties.profilePhoto = newValue || "";
      this.render();
    } else if (name === 'userRole') {
      this.properties.userRole = newValue || "";
      this.render();
    }
  }

  render() {
    if (this.properties.profilePhoto !== "") {
      const adminOption = this.properties.userRole === 'admin' 
        ? `<a href="./adminDashboard.php" class="dropdown-item">View Account Requests</a>` 
        : '';

      this.innerHTML = `
        <header>
            <a href="./index.php"><img src="./images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
            <a href="./index.php"><span id="plan">Plans</span></a> 
            <a href="./index.php"><span id="classes">Classes</span></a> 
            <a href="./equipmentList_pov.php"><span id="train">Train</span></a> 
            <a href="#about-us"><span class="about-us">About Us</span></a> 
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
                <a href="./php/logout_action.php" class="dropdown-item">Logout</a>
              </div>
            </div>
        </header>
      `;
      this.setupDropdown();
    } else {
      this.innerHTML = `
        <header>
            <a href="./index.php"><img src="./images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
            <a href="./index.php"><span id="plan">Plans</span></a> 
            <a href="./index.php"><span id="classes">Classes</span></a> 
            <a href="./equipmentList_pov.php"><span id="train">Train</span></a> 
            <a href="#about-us"><span class="about-us">About Us</span></a> 
            <a href="./logIn.php"><span class="about-us">Login</span></a> 
        </header>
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
        <span id="trademark">Calibre © Limited</span> <span id="contact"><a href="./index.html">Contact us</a></span>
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

  attributeChangedCallback(name, oldValue, newValue){
    if(name === "status"){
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
                <option value="reserved">Reserved</option>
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

    if (item.id != null && Number(item.id) > 0) {
      card.setAttribute('item-id', String(item.id));
      card.setAttribute('equipment-context', 'admin');
    }
    card.setAttribute('img', type.image_path || 'images/imagePath.png');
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
      const response = await fetch('./api/equipment_add_item.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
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
              <span>Image path</span>
              <input type="text" name="image_path" maxlength="500" placeholder="images/example.png" />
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
    const imagePath = (form.image_path.value || '').trim();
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
      const response = await fetch('./api/equipment_add_custom_item.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          zone_id: zoneId,
          name,
          description: description || null,
          image_path: imagePath || null,
          image_alt: imageAlt || null,
        }),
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
      img: "./images/imagePath.png",
      alt: "image description",
      title: "Title",
      status: "Reserved",
      description: "description description description",
      purchasedDate: "2030/05/31"
    };
  }

  static get observedAttributes() {
    return [
      'img',
      'alt',
      'title',
      'status',
      'description',
      'purchasedDate',
      'item-id',
      'equipment-context',
      'pov-can-reserve',
      'pov-hold',
    ];
  }

  parseItemId() {
    const raw = this.getAttribute('item-id');
    if (raw == null || String(raw).trim() === '') return null;
    const n = Number(raw);
    return Number.isFinite(n) && n > 0 ? n : null;
  }

  escapeAttr(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/"/g, '&quot;');
  }

  /** @returns {'pov'|'admin'|''} */
  parseEquipmentContext() {
    const raw = (this.getAttribute('equipment-context') || '').trim().toLowerCase();
    if (raw === 'pov' || raw === 'admin') return raw;
    return '';
  }

  toDatetimeLocalValue(d) {
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
  }

  /** @param {string} localVal from `<input type="datetime-local">` */
  datetimeLocalToSql(localVal) {
    if (!localVal || typeof localVal !== 'string' || !localVal.includes('T')) return '';
    const [d, t] = localVal.split('T');
    const timePart = t.length === 5 ? `${t}:00` : t.length >= 8 ? t.slice(0, 8) : `${t.slice(0, 5)}:00`;
    return `${d} ${timePart}`;
  }

  buildMarkup() {
    const p = this.customProperty;
    const itemId = this.parseItemId();
    const ctx = this.parseEquipmentContext();
    const isPov = ctx === 'pov' && itemId !== null;
    const isAdmin = itemId !== null && !isPov && (ctx === 'admin' || ctx === '');

    const deleteBtn = isAdmin
      ? `<button type="button" class="flip-card__delete" aria-label="Remove equipment" title="Remove">×</button>`
      : '';
    const deleteDialog = isAdmin
      ? `<dialog class="flip-card__delete-dialog">
           <p class="flip-card__delete-prompt">Remove this equipment from the list?</p>
           <p class="flip-card__delete-error" hidden></p>
           <div class="flip-card__delete-actions">
             <button type="button" class="flip-card__delete-cancel button1">Cancel</button>
             <button type="button" class="flip-card__delete-confirm button1">Remove</button>
           </div>
         </dialog>`
      : '';

    const hold = (this.getAttribute('pov-hold') || 'none').toLowerCase();
    let holdHtml = '';
    if (isPov) {
      if (hold === 'self') {
        holdHtml =
          '<p class="flip-card__pov-hold">You have an active reservation for this equipment now.</p>';
      } else if (hold === 'other') {
        holdHtml =
          '<p class="flip-card__pov-hold">Another user has this equipment for the current time. You can still book a non-overlapping window.</p>';
      }
    }

    const canReserveAttr = this.getAttribute('pov-can-reserve') === '1';
    const reserveDialog = isPov && canReserveAttr
      ? `<dialog class="flip-card__reserve-dialog">
           <h3 class="flip-card__reserve-title">Reserve equipment</h3>
           <p class="flip-card__reserve-error" hidden></p>
           <label class="flip-card__reserve-field">
             <span>Starts</span>
             <input type="datetime-local" name="starts_at" required />
           </label>
           <label class="flip-card__reserve-field">
             <span>Ends</span>
             <input type="datetime-local" name="ends_at" required />
           </label>
           <div class="flip-card__reserve-actions">
             <button type="button" class="button1 flip-card__reserve-cancel">Cancel</button>
             <button type="button" class="button1 flip-card__reserve-submit">Save</button>
           </div>
         </dialog>`
      : '';

    const reserveOpenBtn =
      isPov && canReserveAttr
        ? '<button type="button" class="button1 flip-card__reserve-open">Reserve</button>'
        : '';

    const flipMod = isAdmin ? ' flip-card--admin' : isPov ? ' flip-card--pov' : '';

    return `
      <article class="flip-card${flipMod}">
          <div class="flip-card-inner">
              <div class="flip-card-front">
                  <img src="${this.escapeAttr(p.img)}" alt="${this.escapeAttr(p.alt)}" />
                  <p class="title">${this.escapeAttr(p.title)}</p>
                  <c-status status="${this.escapeAttr(p.status)}"></c-status>
              </div>
              <div class="flip-card-back">
                  ${deleteBtn}
                  <p class="title">${this.escapeAttr(p.title)}</p>
                  <p class="description">
                      ${this.escapeAttr(p.description)}
                  </p>
                  ${holdHtml}
                  ${itemId !== null ? `<p class="purchase-date"><strong>Purchased:</strong> ${this.escapeAttr(p.purchasedDate)}</p>` : ''}
                  ${reserveOpenBtn}
              </div>
          </div>
          ${deleteDialog}
          ${reserveDialog}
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
        const res = await fetch('./api/equipment_delete_item.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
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

  bindPovReserveUi() {
    const openBtn = this.querySelector('.flip-card__reserve-open');
    const dialog = this.querySelector('.flip-card__reserve-dialog');
    const cancel = this.querySelector('.flip-card__reserve-cancel');
    const submit = this.querySelector('.flip-card__reserve-submit');
    if (!openBtn || !dialog || !cancel || !submit) return;

    const errEl = this.querySelector('.flip-card__reserve-error');
    const setErr = (msg) => {
      if (!errEl) return;
      errEl.textContent = msg || '';
      errEl.hidden = !msg;
    };

    const startInput = dialog.querySelector('input[name="starts_at"]');
    const endInput = dialog.querySelector('input[name="ends_at"]');

    openBtn.onclick = (e) => {
      e.stopPropagation();
      setErr('');
      const start = new Date();
      const end = new Date(start.getTime() + 60 * 60 * 1000);
      if (startInput) startInput.value = this.toDatetimeLocalValue(start);
      if (endInput) endInput.value = this.toDatetimeLocalValue(end);
      dialog.showModal();
    };
    cancel.onclick = () => {
      setErr('');
      dialog.close();
    };
    submit.onclick = async () => {
      const id = this.parseItemId();
      if (id == null || !startInput || !endInput) return;
      const startsSql = this.datetimeLocalToSql(startInput.value);
      const endsSql = this.datetimeLocalToSql(endInput.value);
      if (!startsSql || !endsSql) {
        setErr('Please choose start and end times.');
        return;
      }
      setErr('');
      submit.disabled = true;
      try {
        const res = await fetch('./api/equipment_reservation_create.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            item_id: id,
            starts_at: startsSql,
            ends_at: endsSql,
          }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          setErr(data.error || 'Could not create reservation.');
          return;
        }
        dialog.close();
        window.location.reload();
      } catch {
        setErr('Network error. Try again.');
      } finally {
        submit.disabled = false;
      }
    };
  }

  render() {
    this.innerHTML = this.buildMarkup();
    const ctx = this.parseEquipmentContext();
    const itemId = this.parseItemId();
    const isPov = ctx === 'pov' && itemId !== null;
    const isAdmin = itemId !== null && !isPov && (ctx === 'admin' || ctx === '');
    if (isAdmin) this.bindDeleteUi();
    if (isPov) this.bindPovReserveUi();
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
    } else if (name === "purchasedDate") {
      this.customProperty.purchasedDate = newValue;
    }
    this.render();
  }
}

class EquipmentPovMyReservations extends HTMLElement {
  connectedCallback() {
    if (this.dataset.initialized === 'true') return;
    this.dataset.initialized = 'true';
    this.render();
    this.bind();
  }

  render() {
    this.innerHTML = `
      <div class="equip-pov-panel">
        <button type="button" class="button1 equip-pov-panel__open">My reservations</button>
        <dialog class="equip-pov-panel__dialog">
          <h3 class="equip-pov-panel__title">My equipment reservations</h3>
          <p class="equip-pov-panel__error" hidden></p>
          <ul class="equip-pov-panel__list"></ul>
          <div class="equip-pov-panel__actions">
            <button type="button" class="button1 equip-pov-panel__close">Close</button>
          </div>
        </dialog>
      </div>`;
  }

  escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  setError(msg) {
    const el = this.querySelector('.equip-pov-panel__error');
    if (!el) return;
    el.textContent = msg || '';
    el.hidden = !msg;
  }

  bind() {
    const dialog = this.querySelector('.equip-pov-panel__dialog');
    this.querySelector('.equip-pov-panel__open')?.addEventListener('click', () => {
      this.setError('');
      dialog?.showModal();
      this.refreshList();
    });
    this.querySelector('.equip-pov-panel__close')?.addEventListener('click', () => dialog?.close());
    dialog?.addEventListener('click', (e) => {
      if (e.target === dialog) dialog.close();
    });
  }

  async refreshList() {
    const ul = this.querySelector('.equip-pov-panel__list');
    if (!ul) return;
    ul.innerHTML = '<li class="equip-pov-panel__loading">Loading…</li>';
    try {
      const res = await fetch('./api/equipment_reservation_list.php', { credentials: 'same-origin' });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        ul.innerHTML = '';
        this.setError(data.error || 'Could not load reservations.');
        return;
      }
      this.setError('');
      const rows = Array.isArray(data.reservations) ? data.reservations : [];
      const active = rows.filter((r) => r && r.cancelled_at == null);
      if (active.length === 0) {
        ul.innerHTML = '<li class="equip-pov-panel__empty">No active reservations.</li>';
        return;
      }
      ul.innerHTML = active
        .map((r) => {
          const title = this.escapeHtml(r.type?.name || 'Equipment');
          const start = this.escapeHtml(String(r.starts_at || ''));
          const end = this.escapeHtml(String(r.ends_at || ''));
          return `<li class="equip-pov-panel__item">
          <div class="equip-pov-panel__item-body">
            <strong>${title}</strong>
            <span class="equip-pov-panel__times">${start} → ${end}</span>
          </div>
          <button type="button" class="button1 equip-pov-panel__cancel" data-reservation-id="${Number(r.id)}">Cancel</button>
        </li>`;
        })
        .join('');
      ul.querySelectorAll('.equip-pov-panel__cancel').forEach((btn) => {
        btn.addEventListener('click', () =>
          this.cancelReservation(Number(btn.getAttribute('data-reservation-id')))
        );
      });
    } catch {
      ul.innerHTML = '';
      this.setError('Network error.');
    }
  }

  async cancelReservation(id) {
    if (!id) return;
    this.setError('');
    try {
      const res = await fetch('./api/equipment_reservation_cancel.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ reservation_id: id }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        this.setError(data.error || 'Could not cancel.');
        return;
      }
      await this.refreshList();
      window.location.reload();
    } catch {
      this.setError('Network error.');
    }
  }
}



customElements.define("c-button1", BotaoBonitao);
customElements.define("c-header", Header);
customElements.define("c-footer", Footer);
customElements.define("c-status", Status);
customElements.define("c-info-card", InfoCard);
customElements.define("c-equipment-pov-reservations", EquipmentPovMyReservations);
customElements.define("c-add-equipment", addEquipment);
customElements.define("c-add-custom-equipment", addCustomEquipment);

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
      const trainerOption = this.properties.userRole === 'trainer'
        ? `<a href="./trainerCalendar.php" class="dropdown-item">My Schedule</a>`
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
                ${trainerOption}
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
    return ['img', 'alt', 'title', 'status', 'description', 'purchasedDate', 'item-id'];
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

  buildMarkup() {
    const p = this.customProperty;
    const itemId = this.parseItemId();
    const deleteBtn = itemId !== null
      ? `<button type="button" class="flip-card__delete" aria-label="Remove equipment" title="Remove">×</button>`
      : '';
    const deleteDialog = itemId !== null
      ? `<dialog class="flip-card__delete-dialog">
           <p class="flip-card__delete-prompt">Remove this equipment from the list?</p>
           <p class="flip-card__delete-error" hidden></p>
           <div class="flip-card__delete-actions">
             <button type="button" class="flip-card__delete-cancel button1">Cancel</button>
             <button type="button" class="flip-card__delete-confirm button1">Remove</button>
           </div>
         </dialog>`
      : '';
    return `
      <article class="flip-card${itemId !== null ? ' flip-card--admin' : ''}">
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
                  ${itemId !== null ? `<p class="purchase-date"><strong>Purchased:</strong> ${this.escapeAttr(p.purchasedDate)}</p>` : ''}
              </div>
          </div>
          ${deleteDialog}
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

  render() {
    this.innerHTML = this.buildMarkup();
    this.bindDeleteUi();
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

class ClassSection extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      img: "./images/imagePath.png",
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
                <img src="${this.customProperty.img}" alt="${this.customProperty.alt}">
            </div>
            <div class="class-section-text">
                <h1>${this.customProperty.title}</h1>
                <p>${this.customProperty.description}</p>
            </div>
            <c-button1 class="class-section-button" textvalue="${this.customProperty.buttontext}" onclick="${this.customProperty.onclick}"></c-button1>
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
              <strong>${lesson.type}</strong>
              <span>${lesson.title}</span>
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

      const meta = [
        lesson.title,
        lesson.kind === 'group' && lesson.capacity ? `cap. ${lesson.capacity}` : null,
        lesson.location || null
      ].filter(Boolean).join(' · ');

      gridHtml += `
          <a class="wc-lesson${statusClass}" href="lesson.php?lesson=${encodeURIComponent(lesson.id)}"
            style="grid-column: ${diffDays + 1}; grid-row: ${(startHour - startH) + 1} / span ${Math.max(1, endHour - startHour)};"
            title="${lesson.title}${meta ? ' — ' + meta : ''}">
            <strong>${lesson.short}</strong>
            ${meta ? `<span>${meta}</span>` : ''}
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

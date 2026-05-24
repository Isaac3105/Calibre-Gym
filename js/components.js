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
  }

  connectedCallback() {
    this.innerHTML = `
      <header>
          <a href="./index.html"><img src="./images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
          <a href="./index.html"><span id="plan">Plans</span></a> 
          <a href="./index.html"><span id="classes">Classes</span></a> 
          <a href="./equipmentList.php"><span id="train">Train</span></a> 
          <a href="#about-us"><span class="about-us">About Us</span></a> 
          <a href="./profile.html"><img src="./images/profilePlaceholder.png" width="50" alt="Profile"></a>
      </header>
    `;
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
    }
  }

  static get observedAttributes() {
    return ['img', 'alt', 'title', 'status', 'description', 'purchasedDate'];
  }

  connectedCallback() {
    this.innerHTML = `
      <article class="flip-card">
          <div class="flip-card-inner">
              <div class="flip-card-front">
                  <img src="${this.customProperty.img}" alt="${this.customProperty.alt}" />
                  <p class="title">${this.customProperty.title}</p>
                  <c-status status="${this.customProperty.status}"></c-status>
              </div>
              <div class="flip-card-back">
                  <p class="title">${this.customProperty.title}</p>
                  <p class="description">
                      ${this.customProperty.description}
                  </p>
                  <p class="purchase-date"><strong>Purchased:</strong> ${this.customProperty.purchasedDate}</p>
              </div>
          </div>
      </article>
    `;
  }

  attributeChangedCallback(name, oldValue, newValue) {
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
    this.innerHTML = `
      <article class="flip-card">
          <div class="flip-card-inner">
              <div class="flip-card-front">
                  <img src="${this.customProperty.img}" alt="${this.customProperty.alt}" />
                  <p class="title">${this.customProperty.title}</p>
                  <c-status status="${this.customProperty.status}"></c-status>
              </div>
              <div class="flip-card-back">
                  <p class="title">${this.customProperty.title}</p>
                  <p class="description">
                      ${this.customProperty.description}
                  </p>
                  <p class="purchase-date"><strong>Purchased:</strong> ${this.customProperty.purchasedDate}</p>
              </div>
          </div>
      </article>
    `;
  }
}

class ClassSection extends HTMLElement {
  constructor(){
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

  static get observedAttributes(){
    return ['img', 'alt', 'title', 'description', 'buttontext', 'onclick'];
  }

  connectedCallback(){
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue){
    if(name === 'img'){
      this.customProperty.img = newValue;
    }
    else if(name === 'alt'){
      this.customProperty.alt = newValue;
    }
    else if(name === 'title'){
      this.customProperty.title = newValue;
    }
    else if(name === 'description'){
      this.customProperty.description = newValue;
    }
    else if(name === 'buttontext'){
      this.customProperty.buttontext = newValue;
    }
    else if(name === 'onclick'){
      this.customProperty.onclick = newValue;
    }
    this.render()
  }

  render(){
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
    } catch(e) {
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
            <a class="lesson-node" href="lesson_member.php?lesson=${encodeURIComponent(lesson.id)}" style="grid-column: ${startColumn} / span ${columnSpan}; grid-row: ${gridRow};">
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

    const startH    = parseInt(this.customProperty.starthour, 10) || 8;
    const endH      = parseInt(this.customProperty.endhour, 10)   || 22;
    const totalRows = endH - startH;

    const baseDateStr = this.customProperty.startdate || new Date().toISOString().split('T')[0];
    const baseDate    = new Date(baseDateStr.replace(/-/g, '/'));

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
      const endParts   = lesson.ends_at.split(' ');
      const datePart   = startParts[0];
      const startHour  = parseInt((startParts[1] || '').split(':')[0], 10);
      const endHour    = parseInt((endParts[1]   || '').split(':')[0], 10);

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
          <a class="wc-lesson${statusClass}" href="lesson_member.php?lesson=${encodeURIComponent(lesson.id)}"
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
customElements.define("c-header", Header);
customElements.define("c-footer", Footer);
customElements.define("c-status", Status);
customElements.define("c-info-card", InfoCard);
customElements.define("c-class-section", ClassSection);
customElements.define('c-day-timeline', DayTimeline);
customElements.define('c-week-calendar', WeekCalendar);


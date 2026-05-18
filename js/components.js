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
    };
  }

  static get observedAttributes() {
    return ['profilePhoto'];
  }

  connectedCallback() {
    this.properties.profilePhoto = this.getAttribute('profilePhoto') || "";
    this.render();
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === 'profilePhoto') {
      this.properties.profilePhoto = newValue || "";
      this.render();
    }
  }

  render() {
    if (this.properties.profilePhoto !== "") {
      this.innerHTML = `
        <header>
            <a href="./index.php"><img src="./images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
            <a href="./index.php"><span id="plan">Plans</span></a> 
            <a href="./index.php"><span id="classes">Classes</span></a> 
            <a href="./equipmentList.php"><span id="train">Train</span></a> 
            <a href="#about-us"><span class="about-us">About Us</span></a> 
            <a href="./profile.php"><img src="${this.properties.profilePhoto}" width="50" alt="Profile"></a>
        </header>
      `;
    } else {
      this.innerHTML = `
        <header>
            <a href="./index.php"><img src="./images/SimpleLogo.svg" width="70" alt="Calibre Gymnasium logo"></a>
            <a href="./index.php"><span id="plan">Plans</span></a> 
            <a href="./index.php"><span id="classes">Classes</span></a> 
            <a href="./equipmentList.php"><span id="train">Train</span></a> 
            <a href="#about-us"><span class="about-us">About Us</span></a> 
            <a href="./login.php"><span class="about-us">Login</span></a> 
        </header>
      `;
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




customElements.define("c-button1", BotaoBonitao);
customElements.define("c-header", Header);
customElements.define("c-footer", Footer);
customElements.define("c-status", Status);
customElements.define("c-info-card", InfoCard);

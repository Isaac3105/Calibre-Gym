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
          <a href="./equipmentList.html"><span id="train">Train</span></a> 
          <a href="#about-us"><span class="about-us">About Us</span></a> 
          <a href="./profile.html"><img src="./images/profilePlaceholder.png" width="50" alt="Profile"></a>
      </header>
    `;
  }
}

customElements.define("c-header", Header);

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

customElements.define("c-footer", Footer);


class Status extends HTMLElement {
  constructor() {
    super();
    this.customProperty = {
      status: "available",
    }
  }
  static observedAttributes = ['status'];

  connectedCallback() {
    this.innerHTML = `
        <p class="status status--${this.customProperty.status}">${this.customProperty.status}</p>
      `;
  }

  attributeChangedCallback(name, oldValue, newValue){
    if(name === "status"){
      this.customProperty.status = newValue;
    }
    this.innerHTML = `
        <p class="status status--${this.customProperty.status}">${this.customProperty.status}</p>
      `;
  }
}

customElements.define("c-status", Status);
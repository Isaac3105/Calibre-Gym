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



customElements.define("c-button1", BotaoBonitao);
customElements.define("c-header", Header);
customElements.define("c-footer", Footer);



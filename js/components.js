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
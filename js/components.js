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

customElements.define("c-button1", BotaoBonitao);
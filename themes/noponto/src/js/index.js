class MenuDropdown extends HTMLElement {
    constructor() {
        super()

        this.toggleLinks = this.querySelectorAll(".menu-item-has-children > a");

        this.init()
    }

    init() {
        this.toggleLinks.forEach((link) => link.addEventListener("click", (event) => this.toggle(event)));
    }

    toggle(event) {
        event.preventDefault()
        const { currentTarget } = event

        const expanded = currentTarget.getAttribute("aria-expanded")

        if (!expanded) {
            currentTarget.setAttribute("aria-expanded", true)
            return
        }

        currentTarget.removeAttribute("aria-expanded")
    }
}

customElements.define('menu-dropdow', MenuDropdown)

class MenuMobile extends HTMLElement {
    constructor() {
        super()

        this.openMenu = document.querySelectorAll(".mobile-menu")
        this.childLinks = this.querySelectorAll(".menu-item-has-children > a")
        this.askGas = this.querySelector("#ask-gas")

        console.log(this.askGas)

        this.init()
    }

    init() {
        this.openMenu.forEach((button) => button.addEventListener("click", (event) => this.toggleButton(event)))

        this.childLinks.forEach((link) => link.addEventListener("click", (event) => this.toggleChildrenLink(event)))

        this.askGas.addEventListener("click", (event) => this.openActionBar(event))
    }

    openActionBar(event) {
        event.preventDefault()

        document.querySelector('action-bar').querySelector('button.bnt-buy').click()
    }

    toggleButton(event) {
        event.preventDefault()

        const { currentTarget } = event

        const buttonActive = currentTarget.getAttribute("aria-expanded")

        if (buttonActive !== "true") {
            currentTarget.setAttribute("aria-expanded", true)
        } else {
            currentTarget.removeAttribute("aria-expanded")
        }

        this.toggleExpanded()
    }

    toggleExpanded() {
        const expanded = this.getAttribute("aria-expanded")

        if (expanded === "false") {
            this.setAttribute("aria-expanded", true)
            return
        }

        this.setAttribute("aria-expanded", false)
    }

    toggleChildrenLink(event) {
        event.preventDefault()

        const { currentTarget } = event

        const li = currentTarget.closest(".menu-item-has-children")

        const liExpanded = li.getAttribute("aria-expanded")

        if (liExpanded !== "true") {
            li.setAttribute("aria-expanded", true)
        } else {
            li.removeAttribute("aria-expanded")
        }
    }
}

customElements.define('menu-mobile', MenuMobile)

class SharesButtons extends HTMLElement {
    constructor() {
        super()

        this.init()
    }

    init() {
        this.querySelectorAll('.sharer').forEach(button => button.addEventListener("click", (e) => {
            console.log(e)
            e.preventDefault()
        }))
    }
}

customElements.define('shares-buttons', SharesButtons)

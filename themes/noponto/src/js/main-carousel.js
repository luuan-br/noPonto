Fancybox.bind("[data-fancybox]", {});

class MainCarousel extends HTMLElement {
    constructor() {
        super()

        this.init()
    }

    init() {
        new Carousel(this, {
            infinite: false,
            transition: "slide"
        })
    }
}

customElements.define('main-carousel', MainCarousel)

class CardSlider extends HTMLElement {
    constructor() {
        super()

        this.init()
    }

    init() {
        this.style.setProperty('--slides-per-page', this.getAttribute('data-slidesPerPage'));

        new Carousel(this, {
            infinite: false,
            center: false,
            slidesPerPage: 'auto',
            transition: false,
        })
    }
}

customElements.define('card-slider', CardSlider)

class TimeLine extends HTMLElement {
    constructor() {
        super()

        this.init()   
    }

    init() {
        this.style.setProperty('--slides-per-page', this.getAttribute('data-slidesPerPage'));

        new Carousel(this, {
            infinite: false,
            center: false,
            slidesPerPage: 'auto',
            Navigation: false,
            transition: false,
            Dots: false,
            Thumbs: {
                type: 'classic',
                Carousel: {
                  slidesPerPage: 1,
                  Navigation: false,
                  center: false,
                  fill: true,
                  dragFree: true,
                },
                thumbTpl: `<button type="button" aria-label="{{GOTO}}">{{%s}}</button>`
            },
        }, { Thumbs })
    }
}

customElements.define('time-line', TimeLine)

class CardSliderMobileOnly extends HTMLElement {
    constructor() {
        super()

        this.init()
    }

    init() {
        this.style.setProperty('--slides-per-page', this.getAttribute('data-slidesPerPage'));

        new Carousel(this, {
            infinite: false,
            center: false,
            slidesPerPage: 'auto',
            transition: false,
            breakpoints: {
                "(min-width: 992px)": {
                    enabled: false,
                },
            }
        })
    }
}

customElements.define('card-slider-mobile-only', CardSliderMobileOnly)

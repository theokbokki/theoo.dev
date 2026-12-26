import Life from "./Life";
import NoteSmallCaps from "./NoteSmallCaps";
import PageTheme from "./PageTheme";

class App {
    constructor() {
        this.notes();
        this.life();
        this.page();
    }

    notes() {
        const content = document.querySelector(".note__content");

        if (content) new NoteSmallCaps(content);
    }

    life() {
        const form = document.querySelector(".life__form");

        if (form) new Life(form)
    }

    page() {
        const theme = document.querySelector(".page__theme");

        if (theme) new PageTheme(theme);
    }
}

addEventListener("DOMContentLoaded", new App());

function birthdateValidation(value = '') {
    return {
        value: value,
        error: "",

        applyMask(e) {
            let v = this.value.replace(/\D/g, "").slice(0, 8);
            if (v.length >= 5) {
                this.value = v.replace(/(\d{2})(\d{2})(\d{0,4})/, "$1/$2/$3");
            } else if (v.length >= 3) {
                this.value = v.replace(/(\d{2})(\d{0,2})/, "$1/$2");
            } else {
                this.value = v;
            }
        },

        validate() {
            const regex = /^(\d{2})\/(\d{2})\/(\d{4})$/;
            const match = this.value.match(regex);

            if (!match) {
                this.error = "Use o formato dd/mm/aaaa";
                return;
            }

            const [_, dayStr, monthStr, yearStr] = match;
            const day = Number(dayStr);
            const month = Number(monthStr);
            const year = Number(yearStr);

            const date = new Date(year, month - 1, day);

            const isValid =
                date.getFullYear() === year &&
                date.getMonth() === month - 1 &&
                date.getDate() === day;

            if (!isValid) {
                this.error = "Data inválida";
            } else {
                this.error = "";
            }
        },
    };
}

window.birthdateValidation = birthdateValidation;
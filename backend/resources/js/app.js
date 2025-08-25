import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;

// Об'єднаний компонент, який керує логікою
window.cityHandler = function (csrfToken, initialCityName, initialCityId) {
    return {
        // Початкові значення
        cityName: initialCityName,
        cityId: initialCityId,
        suggestions: [],

        // Метод для пошуку міст
        searchCities() {
            if (this.cityName.length < 2) {
                this.suggestions = [];
                return;
            }
            fetch(`/cities/search?query=${encodeURIComponent(this.cityName)}`)
                .then((res) => res.json())
                .then((data) => {
                    this.suggestions = data;
                })
                .catch((err) => console.error("Search error:", err));
        },

        // Метод для вибору міста зі списку
        selectCity(city) {
            this.cityName = city.name;
            this.cityId = city.id;
            this.suggestions = []; // Приховуємо список після вибору
        },

        // Метод для створення нового міста, якщо його немає
        async createCityIfNeeded() {
            // Перевіряємо, чи є текст у полі та чи не обрано місто
            if (this.cityName.trim().length > 0 && !this.cityId) {
                const formData = new FormData();
                formData.append("name", this.cityName.trim());
                formData.append("_token", csrfToken);

                try {
                    const res = await fetch("/cities/store", {
                        method: "POST",
                        body: formData,
                    });
                    const city = await res.json();
                    if (city.id) {
                        this.cityId = city.id; // Отримуємо ID нового міста
                    }
                } catch (error) {
                    console.error("City creation error:", error);
                }
            }
        },

        // Головний метод, який перехоплює відправку форми
        async handleSubmit(event) {
            event.preventDefault(); // Зупиняємо стандартну відправку форми

            // Спочатку спробуємо створити місто, якщо воно нове
            await this.createCityIfNeeded();

            // Відправляємо форму, коли ID міста вже є
            event.target.submit();
        },
    };
};

Alpine.start();

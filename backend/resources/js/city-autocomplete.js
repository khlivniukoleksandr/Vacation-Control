document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("city-input");
    const hiddenId = document.getElementById("city-id");
    const suggestionsContainer = document.getElementById(
        "city-suggestions-container"
    );
    if (!input || !hiddenId || !suggestionsContainer) return;

    const fetchCities = (query) => {
        if (query.length < 2) {
            suggestionsContainer.innerHTML = "";
            return;
        }

        fetch(`/cities/search?query=${encodeURIComponent(query)}`)
            .then((response) => response.json())
            .then((cities) => {
                let html = "<ul>";
                cities.forEach((city) => {
                    html += `<li data-id="${city.id}">${city.name}</li>`;
                });
                html += "</ul>";

                suggestionsContainer.innerHTML = html;

                suggestionsContainer.querySelectorAll("li").forEach((li) => {
                    li.addEventListener("mousedown", (e) => {
                        e.preventDefault();
                        input.value = li.textContent;
                        hiddenId.value = li.dataset.id;
                        suggestionsContainer.innerHTML = "";
                    });
                });
            });
    };

    input.addEventListener("input", () => {
        const query = input.value.trim();
        hiddenId.value = "";
        fetchCities(query);
    });

    input.addEventListener("blur", () => {
        const query = input.value.trim();

        if (query.length > 0 && hiddenId.value === "") {
            const formData = new FormData();
            formData.append("name", query);
            formData.append("_token", "{{ csrf_token() }}");

            fetch("/cities/store", {
                method: "POST",
                body: formData,
            })
                .then((response) => response.json())
                .then((city) => {
                    hiddenId.value = city.id;
                });
        }
    });
});

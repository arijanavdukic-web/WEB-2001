// Resolve only known local assets. Unrecognized foods keep a plain result card.
function foodPhoto(name) {
    const matches = [
        [/^(?:red |green )?apples?$/, "apple"],
        [/^(?:boiled |hard.boiled )?eggs?$/, "egg"],
        [/^(?:rolled |steel.cut )?oats$|^oatmeal$/, "oats"],
        [/^(?:grilled |cooked )?chicken breast$/, "chicken"],
        [/^(?:cooked |white |cooked white )?rice$/, "rice"],
        [/^blueberr(y|ies)$/, "berries"],
        [/^salmon$/, "dinner"],
        [/^salad$|^vegetable salad$/, "salad"],
        [/^beans$|^pinto beans$/, "beans"],
        [/^cheese$|^cheddar cheese$/, "cheese"],
        [/^egg on toast$/, "toast"]
    ];
    const match = matches.find(([pattern]) => pattern.test(String(name).trim().toLowerCase()));
    return match ? `<img class="meal-cover" src="assets/images/${match[1]}.webp" alt="" loading="lazy">` : "";
}

function initializeFoodSearch() {
    const searchButton = document.getElementById("searchFoodButton");
    const searchInput = document.getElementById("foodQuery");
    const resultsContainer = document.getElementById("foodResults");
    const messageContainer = document.getElementById("foodSearchMessage");

    if (!searchButton || !searchInput || !resultsContainer) return;

    async function searchFoods() {
        if (searchButton.disabled) return;
        const query = searchInput.value.trim();
        document.getElementById("addFoodPanel")?.remove();

        if (!query) {
            messageContainer.innerHTML =
                '<div class="alert alert-warning">Please enter a food name.</div>';
            return;
        }

        searchButton.disabled = true;
        searchButton.textContent = "Searching...";
        messageContainer.innerHTML = "";
        resultsContainer.innerHTML = "Searching food database...";

        try {
            const {foods,remoteFailed,localFailed} = await FoodService.searchAll(query);
            const labels = {
                local: "My catalogue", usda_live: "USDA · live",
                usda_snapshot: "USDA · April 2018", off_live: "Open Food Facts · live"
            };
            if (foods.some(food => food.source === "off_live")) {
                messageContainer.innerHTML = '<small>Live product data from <a href="https://world.openfoodfacts.org/" target="_blank" rel="noopener">Open Food Facts</a> (<a href="https://opendatacommons.org/licenses/odbl/1-0/" target="_blank" rel="noopener">ODbL</a>).</small>';
            } else if (foods.some(food => food.source === "usda_snapshot")) {
                messageContainer.textContent = "Showing downloaded USDA data and any saved matches.";
            } else if (remoteFailed) {
                messageContainer.textContent = "Online search unavailable. Showing saved matches only.";
            }
            if (localFailed) messageContainer.append(" Saved foods could not be loaded.");
            if (!foods.length) {
                resultsContainer.innerHTML =
                    '<div class="alert alert-info">No foods found.</div>';
                return;
            }

            resultsContainer.innerHTML = foods.map((food, index) => {
                const name = food.name || food.description || "Unknown food";
                const calories = Number(food.calories ?? 0);
                const protein = Number(food.protein ?? 0);
                const carbohydrates = Number(food.carbohydrates ?? 0);
                const fat = Number(food.fat ?? 0);

                return `
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card h-100 shadow-sm food-card">
                            ${foodPhoto(name)}
                            <div class="card-body">
                                <div class="small text-success fw-semibold mb-2">${labels[food.source] || "USDA"}</div>
                                <h5 class="fw-bold">${escapeFoodText(name)}</h5>
                                <p class="text-secondary small">Nutrition per 100 g</p>

                                <div class="nutrition-value">
                                    ${calories.toFixed(1)} kcal
                                </div>

                                <hr>

                                <div class="small mb-3">
                                    <div>Protein: ${protein.toFixed(1)} g</div>
                                    <div>Carbohydrates: ${carbohydrates.toFixed(1)} g</div>
                                    <div>Fat: ${fat.toFixed(1)} g</div>
                                </div>

                                <button
                                    class="btn btn-success w-100"
                                    data-add-food="${index}">
                                    + Add to Diary
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join("");

            resultsContainer.querySelectorAll("[data-add-food]").forEach(button => {
                button.addEventListener("click", () => {
                    const food = foods[Number(button.dataset.addFood)];
                    showAddFoodForm(food);
                });
            });

        } catch (error) {
            console.error(error);
            messageContainer.innerHTML = `
                <div class="alert alert-danger">
                    ${escapeFoodText(error.message)}
                </div>
            `;
            resultsContainer.innerHTML = "";
        } finally {
            searchButton.disabled = false;
            searchButton.textContent = "Search";
        }
    }

    searchButton.addEventListener("click", searchFoods);

    searchInput.addEventListener("keydown", event => {
        if (event.key === "Enter") searchFoods();
    });
}

function showAddFoodForm(food) {
    const name = food.name || food.description || "Unknown food";

    const calories = Number(food.calories ?? 0);
    const protein = Number(food.protein ?? 0);
    const carbohydrates = Number(food.carbohydrates ?? 0);
    const fat = Number(food.fat ?? 0);

    const modal = document.createElement("div");

    modal.className = "card shadow-lg mt-3";
    modal.id = "addFoodPanel";

    modal.innerHTML = `
        <div class="card-body">
            <h5 class="fw-bold">Add ${escapeFoodText(name)}</h5>

            <div class="mb-3">
                <label class="form-label" for="servingGrams">
                    Serving size (grams)
                </label>
                <input
                    type="number"
                    class="form-control"
                    id="servingGrams"
                    min="1"
                    max="5000"
                    step="1"
                    value="100">
            </div>

            <div class="mb-3">
                <label class="form-label" for="mealType">
                    Select meal
                </label>
                <select class="form-select" id="mealType">
                    <option value="breakfast">Breakfast</option>
                    <option value="lunch">Lunch</option>
                    <option value="dinner">Dinner</option>
                    <option value="snack">Snack</option>
                </select>
            </div>

            <div id="addFoodMessage" class="small mb-2"></div>

            <button class="btn btn-success" id="confirmAddFood">
                Save to Diary
            </button>

            <button class="btn btn-outline-secondary" id="cancelAddFood">
                Cancel
            </button>
        </div>
    `;

    document.getElementById("addFoodPanel")?.remove();
    document.getElementById("foodResults").after(modal);
    modal.scrollIntoView({
    behavior: "smooth",
    block: "center"
});

    document.getElementById("cancelAddFood").addEventListener("click", () => {
        modal.remove();
    });

    document.getElementById("confirmAddFood").addEventListener("click", async () => {
        const grams = Number(document.getElementById("servingGrams").value);
        const mealType = document.getElementById("mealType").value;
        const message = document.getElementById("addFoodMessage");
        const saveButton = document.getElementById("confirmAddFood");

        if (!Number.isFinite(grams) || grams <= 0 || grams > 5000) {
            message.innerHTML =
                '<span class="text-danger">Enter a valid serving size.</span>';
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        try {
            const foodData = {
                name: String(name).substring(0, 150),
                calories_per_100g: calories,
                protein_per_100g: protein,
                carbohydrates_per_100g: carbohydrates,
                fat_per_100g: fat
            };

            await DiaryService.log({
                ...(food.food_id ? {food_id: food.food_id} : {food: foodData}),
                meal_date: todayLocal(), meal_type: mealType, serving_grams: grams
            });

            message.innerHTML =
                '<span class="text-success">Food added successfully!</span>';

            setTimeout(() => {
                modal.remove();
            }, 900);

        } catch (error) {
            console.error(error);
            message.innerHTML = `
                <span class="text-danger">${escapeFoodText(error.message)}</span>
            `;
            saveButton.disabled = false;
            saveButton.textContent = "Save to Diary";
        }
    });
}

const FoodSearchController = {init: initializeFoodSearch};

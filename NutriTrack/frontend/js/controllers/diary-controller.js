async function initializeDiary() {
    const dateInput = document.getElementById("diaryDate");
    if (!dateInput) return;

    const today = todayLocal();
    dateInput.value = today;

    async function loadDiary() {
        const selectedDate = dateInput.value;

        try {
            const meals = await MealService.list();
            const dayMeals = meals.filter(meal =>
                meal.meal_date === selectedDate
            );

            const mealTypes = ["breakfast", "lunch", "dinner", "snack"];

            let totalFoods = 0;
            let totalCalories = 0;
            let totalProtein = 0;
            let totalCarbs = 0;
            let totalFat = 0;

            for (const type of mealTypes) {
                const matching = dayMeals.filter(item => item.meal_type === type);
                const container = document.getElementById(`diary-${type}`);

                if (!container) continue;

                if (!matching.length) {
                    container.innerHTML =
                        '<p class="text-secondary small mb-0">No foods added yet.</p>';
                    continue;
                }

                const entries = (await Promise.all(matching.map(meal => EntryService.byMeal(meal.meal_id)))).flat();

                if (!entries.length) {
                    container.innerHTML =
                        '<p class="text-secondary small mb-0">No foods added yet.</p>';
                    continue;
                }

                totalFoods += entries.length;

                container.innerHTML = entries.map(entry => {
                const grams = Number(entry.serving_grams);
                const caloriesPer100g = Number(entry.calories_per_100g);

                const entryCalories = caloriesPer100g * grams / 100;

                const entryProtein =
                    Number(entry.protein_per_100g) * grams / 100;

                const entryCarbs =
                    Number(entry.carbohydrates_per_100g) * grams / 100;

                const entryFat =
                    Number(entry.fat_per_100g) * grams / 100;

                totalCalories += entryCalories;
                totalProtein += entryProtein;
                totalCarbs += entryCarbs;
                totalFat += entryFat;

                return `
                    <div class="d-flex justify-content-between align-items-center border-top py-2">
                        <div>
                            <div class="fw-semibold">${escapeFoodText(entry.food_name)}</div>
                            <div class="text-secondary small">${grams.toFixed(0)} g</div>

                            <button
                                class="btn btn-sm btn-outline-primary mt-1"
                                data-edit-entry="${entry.entry_id}"
                                data-current-grams="${grams}">
                                Edit
                            </button>
                        </div>

                        <div class="text-end">
                            <div class="fw-semibold">
                                ${entryCalories.toFixed(1)} kcal
                            </div>

                            <div class="text-secondary small">
                                P: ${entryProtein.toFixed(1)} g |
                                C: ${entryCarbs.toFixed(1)} g |
                                F: ${entryFat.toFixed(1)} g
                            </div>

                            <button
                                class="btn btn-sm btn-outline-danger mt-1"
                                data-delete-entry="${entry.entry_id}">
                                Remove
                            </button>
                        </div>
                    </div>
                `;
            }).join("");

                container.querySelectorAll("[data-delete-entry]").forEach(button => {
                    button.addEventListener("click", async () => {
                        if (!confirm("Remove this food from your diary?")) return;
                        try {
                            await EntryService.remove(button.dataset.deleteEntry);
                            await loadDiary();
                        } catch (error) { alert(error.message); }
                    });
                });

                container.querySelectorAll("[data-edit-entry]").forEach(button => {
                    button.addEventListener("click", async () => {
                        const entryId = Number(button.dataset.editEntry);
                        const currentGrams = Number(button.dataset.currentGrams);

                        const newGrams = prompt(
                            "Enter the new serving size in grams:",
                            currentGrams
                        );

                        if (newGrams === null) {
                            return;
                        }

                        const grams = Number(newGrams);

                        if (!Number.isFinite(grams) || grams <= 0 || grams > 5000) {
                            alert("Please enter a value between 1 and 5000 grams.");
                            return;
                        }

                        button.disabled = true;
                        button.textContent = "Saving...";

                        try {
                            await EntryService.update(entryId, {
                                serving_grams: grams
                            });

                            await loadDiary();

                        } catch (error) {
                            console.error("Update food error:", error);
                            alert(error.message);

                            button.disabled = false;
                            button.textContent = "Edit";
                        }
                    });
                });
            }

            const stats = document.querySelectorAll(".diary-stat-value");

            if (stats[0]) stats[0].textContent = dayMeals.length;
            if (stats[1]) stats[1].textContent = totalFoods;
            if (stats[2]) {
                stats[2].textContent = `${totalCalories.toFixed(0)} kcal`;
            }
            const macroStats = document.getElementById("diaryMacroStats");

if (macroStats) {
    macroStats.innerHTML = `
        <div class="row g-3 mt-2">
            <div class="col-4">
                <div class="border rounded p-3 text-center">
                    <div class="text-secondary small">Protein</div>
                    <div class="fw-bold">${totalProtein.toFixed(1)} g</div>
                </div>
            </div>

            <div class="col-4">
                <div class="border rounded p-3 text-center">
                    <div class="text-secondary small">Carbs</div>
                    <div class="fw-bold">${totalCarbs.toFixed(1)} g</div>
                </div>
            </div>

            <div class="col-4">
                <div class="border rounded p-3 text-center">
                    <div class="text-secondary small">Fat</div>
                    <div class="fw-bold">${totalFat.toFixed(1)} g</div>
                </div>
            </div>
        </div>
    `;
}

        } catch (error) {
            console.error("Diary loading error:", error);

            const message = document.getElementById("diaryMessage");
            if (message) {
                message.textContent = error.message;
            }
        }
    }

    dateInput.addEventListener("change", loadDiary);
    await loadDiary();
}

const DiaryController = {init: initializeDiary};

async function initializeDashboard() {
    const message = document.getElementById("dashboardMessage");

    try {
        const today = todayLocal();

        const meals = await MealService.list();

        const dayMeals = meals.filter(meal =>
            meal.meal_date === today
        );

        let totalCalories = 0;
        let totalProtein = 0;
        let totalCarbs = 0;
        let totalFat = 0;
        let totalFoods = 0;

        const goals = await GoalService.list();
        const target = goals.find(g => g.goal_type === "daily_calories");
        const mealTypes = ["breakfast", "lunch", "dinner", "snack"];

        for (const type of mealTypes) {
            const container = document.getElementById(`dashboard-${type}`);

            if (!container) return;
            const matching = dayMeals.filter(item =>
                item.meal_type === type
            );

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

            let mealCalories = 0;

            container.innerHTML = entries.map(entry => {
                const grams = Number(entry.serving_grams);
                const calories = Number(entry.calories_per_100g) * grams / 100;
                const protein = Number(entry.protein_per_100g) * grams / 100;
                const carbs = Number(entry.carbohydrates_per_100g) * grams / 100;
                const fat = Number(entry.fat_per_100g) * grams / 100;

                totalCalories += calories;
                totalProtein += protein;
                totalCarbs += carbs;
                totalFat += fat;
                mealCalories += calories;

                return `
                    <div class="border-top py-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">
                                ${escapeFoodText(entry.food_name)}
                            </span>
                            <span class="fw-semibold">
                                ${calories.toFixed(0)} kcal
                            </span>
                        </div>

                        <div class="text-secondary small">
                            ${grams.toFixed(0)} g
                        </div>
                    </div>
                `;
            }).join("");

            container.innerHTML += `
                <div class="border-top pt-2 mt-1 fw-semibold text-success">
                    Meal total: ${mealCalories.toFixed(0)} kcal
                </div>
            `;
        }

        document.getElementById("dashboardCalories").textContent =
            `${totalCalories.toFixed(0)} kcal`;

        document.getElementById("dashboardMeals").textContent =
            dayMeals.length;

        document.getElementById("dashboardFoods").textContent =
            totalFoods;

        document.getElementById("dashboardProtein").textContent =
            `${totalProtein.toFixed(1)} g`;

        document.getElementById("dashboardCarbs").textContent =
            `${totalCarbs.toFixed(1)} g`;

        document.getElementById("dashboardFat").textContent =
            `${totalFat.toFixed(1)} g`;

        if (target && !window.Highcharts && document.getElementById("goalChart")) {
            const chart = document.getElementById("goalChart");
            const bar = document.createElement("progress");
            bar.max = Number(target.target_value);
            bar.value = totalCalories;
            bar.setAttribute("aria-label", "Daily calorie progress");
            chart.className = "card p-3";
            chart.textContent = Math.round(totalCalories) + " of " + bar.max + " kcal";
            chart.appendChild(bar);
        }
        if (target && window.Highcharts && document.getElementById("goalChart")) {
            Highcharts.chart("goalChart", {
                chart: {type:"bar", height:180}, title:{text:"Daily calories"},
                xAxis:{categories:["Consumed", "Goal"]}, yAxis:{title:{text:"kcal"}},
                series:[{name:"kcal", color:"#198754", data:[Math.round(totalCalories), Number(target.target_value)]}],
                legend:{enabled:false}, credits:{enabled:false}
            });
        }
    } catch (error) {
        console.error("Dashboard loading error:", error);

        if (message) {
            message.textContent = error.message;
            message.className = "text-danger small mb-3";
        }
    }
}

const DashboardController = {init: initializeDashboard};

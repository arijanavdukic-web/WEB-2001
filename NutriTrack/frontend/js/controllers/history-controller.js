async function initializeHistory() {
    const message = document.getElementById("historyMessage");
    const filter = document.getElementById("historyFilter");
    const tableBody = document.getElementById("historyTableBody");

    async function loadHistory() {
        try {
            message.textContent = "";
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-4">
                        Loading history...
                    </td>
                </tr>
            `;

            const meals = await MealService.list();

            // Group meals and food entries by date.
            const history = {};

            for (const meal of meals) {
                const date = meal.meal_date;

                if (!date) continue;

                if (!history[date]) {
                    history[date] = {
                        meals: 0,
                        foods: 0,
                        calories: 0
                    };
                }

                history[date].meals++;

                const entries = await EntryService.byMeal(
                    meal.meal_id
                );

                history[date].foods += entries.length;

                for (const entry of entries) {
                    const grams = Number(entry.serving_grams) || 0;
                    const caloriesPer100g =
                        Number(entry.calories_per_100g) || 0;

                    history[date].calories +=
                        caloriesPer100g * grams / 100;
                }
            }

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const selectedPeriod = filter.value;

            let dates = Object.keys(history).sort((a, b) =>
                b.localeCompare(a)
            );

            if (selectedPeriod !== "all") {
                const days = Number(selectedPeriod);
                const startDate = new Date(today);

                startDate.setDate(startDate.getDate() - (days - 1));

                const startString = [
                    startDate.getFullYear(),
                    String(startDate.getMonth() + 1).padStart(2, "0"),
                    String(startDate.getDate()).padStart(2, "0")
                ].join("-");

                const todayString = [
                    today.getFullYear(),
                    String(today.getMonth() + 1).padStart(2, "0"),
                    String(today.getDate()).padStart(2, "0")
                ].join("-");

                dates = dates.filter(date =>
                    date >= startString && date <= todayString
                );
            }

            const periodLabels = {
                "7": "Last 7 days",
                "30": "Last 30 days",
                "all": "All time"
            };

            document.getElementById("historyPeriod").textContent =
                periodLabels[selectedPeriod];

            document.getElementById("historyPeriodDescription").textContent =
                selectedPeriod === "all"
                    ? "All days with recorded meals."
                    : `Showing recorded days from the ${periodLabels[selectedPeriod].toLowerCase()}.`;

            document.getElementById("historyStatus").textContent =
                `${dates.length} recorded ${dates.length === 1 ? "day" : "days"}`;

            document.getElementById("historyStatusDescription").textContent =
                dates.length > 0
                    ? "Your nutrition records are available below."
                    : "No meals recorded during this period.";

            if (dates.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="assets/icons/history.svg" width="20" height="20" alt="">
                            <h6 class="fw-bold mt-3">Nothing to show yet</h6>
                            <p class="text-secondary small mb-0">
                                Add meals to your diary to build your history.
                            </p>
                        </td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = dates.map(date => {
                const day = history[date];

                const formattedDate = new Date(
                    `${date}T00:00:00`
                ).toLocaleDateString(undefined, {
                    day: "numeric",
                    month: "short",
                    year: "numeric"
                });

                return `
                    <tr>
                        <td class="fw-semibold">
                            ${formattedDate}
                        </td>
                        <td>${day.meals}</td>
                        <td>${day.foods}</td>
                        <td class="fw-semibold">
                            ${day.calories.toFixed(0)} kcal
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success">
                                Recorded
                            </span>
                        </td>
                    </tr>
                `;
            }).join("");

        } catch (error) {
            console.error("History loading error:", error);

            message.textContent = error.message;
            message.className = "text-danger small mb-3";

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-danger py-4">
                        Could not load nutrition history.
                    </td>
                </tr>
            `;
        }
    }

    filter.addEventListener("change", loadHistory);

    await loadHistory();
}

const HistoryController = {init: initializeHistory};

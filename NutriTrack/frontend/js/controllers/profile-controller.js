async function initializeProfile() {
    $("#factorButtons").on("click", "button", async function () {
        try {
            const result = await AuthService.factor(this.dataset.action, $("#factorCode").val());
            $("#factorResult").text(result.setup_key ? "Enter this key into your authenticator: " + result.setup_key : result.message);
            $("#factorCode").val("");
        } catch (error) { $("#factorResult").text(error.message); }
    });
    const form = document.getElementById("profileForm");
    const message = document.getElementById("profileMessage");
    const saveButton = document.getElementById("saveProfileButton");

    if (!form) return;

    let existingGoals = [];

    function showMessage(text, type = "success") {
        message.textContent = text;
        message.className = `alert alert-${type} small mb-3`;
    }

    function updateProfileCard(name, email) {
        document.getElementById("profileDisplayName").textContent = name?.trim() || "User";
        document.getElementById("profileDisplayEmail").textContent = email?.trim() || "";
    }

    function rememberProfile(name, email) {
        for (const id of ["username", "email", "calorieGoal", "proteinGoal"]) {
            const input = form.querySelector("#" + id);
            input.defaultValue = input.value;
        }
        updateProfileCard(name, email);
    }

    saveButton.disabled = true;

    try {
        const [userResponse, goalsResponse] = await Promise.all([
            AuthService.me(),
            GoalService.list()
        ]);

        if (!form.isConnected) return;
        const user = userResponse;
        existingGoals = Array.isArray(goalsResponse)
            ? goalsResponse
            : [];

        if (!user) {
            throw new Error("User profile could not be found.");
        }

        document.getElementById("username").value = user.name || "";
        document.getElementById("email").value = user.email || "";

        const calorieGoal = existingGoals.find(
            goal => goal.goal_type === "daily_calories"
        );

        const proteinGoal = existingGoals.find(
            goal => goal.goal_type === "daily_protein"
        );

        document.getElementById("calorieGoal").value =
            calorieGoal ? Number(calorieGoal.target_value) : "";

        document.getElementById("proteinGoal").value =
            proteinGoal ? Number(proteinGoal.target_value) : "";

        rememberProfile(user.name, user.email);
        saveButton.disabled = false;

    } catch (error) {
        console.error("Profile loading error:", error);
        showMessage(error.message, "danger");
        form.querySelectorAll("input, button").forEach(element => {
            element.disabled = true;
        });
        return;
    }

    form.addEventListener("submit", async event => {
        event.preventDefault();

        const name = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();

        const calorieValue =
            document.getElementById("calorieGoal").value.trim();

        const proteinValue =
            document.getElementById("proteinGoal").value.trim();

        if (!name || !email) {
            showMessage("Name and email are required.", "warning");
            return;
        }

        if (name.length > 100 || email.length > 150) {
            showMessage("Name or email is too long.", "warning");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showMessage("Please enter a valid email address.", "warning");
            return;
        }

        const calorieTarget = calorieValue === ""
            ? null
            : Number(calorieValue);

        const proteinTarget = proteinValue === ""
            ? null
            : Number(proteinValue);

        if (
            calorieTarget !== null &&
            (!Number.isFinite(calorieTarget) ||
                calorieTarget <= 0 ||
                calorieTarget > 100000)
        ) {
            showMessage("Enter a valid calorie target.", "warning");
            return;
        }

        if (
            proteinTarget !== null &&
            (!Number.isFinite(proteinTarget) ||
                proteinTarget <= 0 ||
                proteinTarget > 10000)
        ) {
            showMessage("Enter a valid protein target.", "warning");
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        try {
            // Update personal information.
            await AuthService.update({
                name: name,
                email: email
            });

            // Save or update each nutrition goal.
            const goalValues = [
                {
                    type: "daily_calories",
                    value: calorieTarget
                },
                {
                    type: "daily_protein",
                    value: proteinTarget
                }
            ];

            for (const item of goalValues) {
                const existingGoal = existingGoals.find(
                    goal => goal.goal_type === item.type
                );

                // Empty input means delete an existing target.
                if (item.value === null) {
                    if (existingGoal) {
                        await GoalService.remove(existingGoal.goal_id);
                    }
                    continue;
                }

                if (existingGoal) {
                    await GoalService.update(
                        existingGoal.goal_id,
                        { target_value: item.value }
                    );
                } else {
                    await GoalService.create({
                        goal_type: item.type,
                        target_value: item.value
                    });
                }
            }

            // Refresh the saved goals.
            const refreshedGoals =
                await GoalService.list();

            existingGoals = Array.isArray(refreshedGoals)
                ? refreshedGoals
                : [];

            if (!form.isConnected) return;
            rememberProfile(name, email);

            showMessage("Profile and nutrition goals saved successfully.");

        } catch (error) {
            console.error("Profile saving error:", error);
            showMessage(error.message, "danger");
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = "Save changes";
        }
    });

    form.addEventListener("reset", () => {
        setTimeout(() => {
            if (!form.isConnected) return;
            const name = document.getElementById("username").value;
            const email = document.getElementById("email").value;
            updateProfileCard(name || "User", email || "");
            message.textContent = "";
            message.className = "small mb-3";
        }, 0);
    });
}

const ProfileController = {init: initializeProfile};

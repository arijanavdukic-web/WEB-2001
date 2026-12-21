const RecordsController = {
    init() {
        const categories = {
            meals: [MealService,"meal_id",["meal_date","meal_type"]],
            entries: [EntryService,"entry_id",["food_id","serving_grams"]],
            goals: [GoalService,"goal_id",["goal_type","target_value"]],
            summaries: [SummaryService,"summary_id",["summary_date","total_calories"]],
            foods: [FoodService,"food_id",["name","calories_per_100g","protein_per_100g","fat_per_100g","carbohydrates_per_100g"]],
            users: [UserService,"user_id",["name","email","password"]]
        };
        if (Auth.user.role !== "admin") $(".admin-only").remove();
        let editId, service, key, fields, choices, type, revision = 0;
        const label = name => name.replaceAll("_"," ");
        const fail = error => $("#recordError").text(error.message);
        function form(row = {}) {
            editId = row[key];
            $("#saveRecord").text(editId ? "Save changes" : "Add");
            $("#recordFields").empty();
            for (const field of fields) {
                const group = $("<label class='col-md-4 text-capitalize'>").text(label(field)).appendTo("#recordFields");
                let input;
                if (choices[field]) {
                    input = $("<select class='form-select'>");
                    for (const [id,text] of choices[field]) input.append(new Option(text,id));
                    if (editId && field === "food_id") input.prop("disabled",true);
                } else {
                    const kind = field.endsWith("_date") ? "date" : ({name:"text",email:"email",password:"password"}[field] || "number");
                    input = $("<input class='form-control'>").attr("type",kind);
                    if (kind === "number") input.attr({min:0,step:0.01});
                    if (kind === "date") input.val(todayLocal());
                }
                if (row[field] != null) input.val(row[field]);
                input.attr("name",field).prop("required",!(field === "password" && editId)).appendTo(group);
            }
        }
        async function refresh() {
            const version = ++revision;
            $("#recordError,#recordsTable thead,#recordsTable tbody,#recordFields").empty();
            $("#recordForm").hide();
            type = $("#recordType").val();
            [service,key,fields] = categories[type];
            const entries = type === "entries";
            const parent = $("#parentMeal").toggle(entries);
            choices = {
                meal_type:["breakfast","lunch","dinner","snack"].map(v=>[v,v]),
                goal_type:[["daily_calories","Daily calories"],["daily_protein","Daily protein"]]
            };
            if (entries) {
                const [meals,foods] = await Promise.all([MealService.list(), FoodService.list()]);
                if (revision !== version) return;
                const selected = parent.val();
                parent.empty();
                meals.forEach(m=>parent.append(new Option(m.meal_date+" · "+m.meal_type+" #"+m.meal_id,m.meal_id)));
                if (meals.some(m=>m.meal_id == selected)) parent.val(selected);
                if (!meals.length) return $("#recordError").text("Create a meal first.");
                choices.food_id = foods.map(f=>[f.food_id,f.name]);
            }
            const rows = entries ? await EntryService.byMeal(parent.val()) : await service.list();
            if (revision !== version) return;
            $("#recordForm").show();
            form();
            const columns = fields.filter(f=>f!=="password");
            if (type === "users") columns.push("role");
            const header = $("<tr>").appendTo("#recordsTable thead");
            [...columns,"Actions"].forEach(f=>$("<th>").text(label(f)).appendTo(header));
            for (const row of rows) {
                const tr = $("<tr>").appendTo("#recordsTable tbody");
                columns.forEach(f=>$("<td>").text(f==="food_id"?row.food_name:row[f]).appendTo(tr));
                const actions = $("<td>").appendTo(tr);
                $("<button class='btn btn-sm btn-outline-success'>Edit</button>").on("click",()=>form(row)).appendTo(actions);
                $("<button class='btn btn-sm btn-outline-danger ms-2'>Delete</button>").on("click",async ()=>{
                    if (!confirm("Delete this record and any dependent entries?")) return;
                    try { await service.remove(row[key]); await refresh(); } catch(error) { fail(error); }
                }).appendTo(actions);
            }
        }
        $("#recordType,#parentMeal").on("change",()=>refresh().catch(fail));
        $("#cancelRecord").on("click",()=>form());
        $("#recordForm").on("submit",async function(e) {
            e.preventDefault();
            const data = Object.fromEntries(new FormData(this));
            if (type === "entries" && !editId) data.meal_id = $("#parentMeal").val();
            try {
                if (editId) await service.update(editId,data);
                else await service.create(data);
                await refresh();
            } catch(error) { fail(error); }
        });
        refresh().catch(fail);
    }
};

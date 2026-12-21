const FoodService = {
    search: name => RestClient.request("GET", "/foods?name=" + encodeURIComponent(name)),
    external: query => RestClient.request("GET", "/external/foods?query=" + encodeURIComponent(query)),
    async searchAll(query) {
        const [remote, saved] = await Promise.allSettled([this.external(query), this.search(query)]);
        if (remote.status === "rejected" && saved.status === "rejected") throw remote.reason;
        const local = saved.status === "fulfilled" ? saved.value.map(row => ({
            ...row, source: "local", calories: row.calories_per_100g, protein: row.protein_per_100g,
            fat: row.fat_per_100g, carbohydrates: row.carbohydrates_per_100g
        })) : [];
        const external = remote.status === "fulfilled" ? remote.value : [];
        const key = row => row.name.trim().toLowerCase() + "|" + [row.calories,row.protein,row.fat,row.carbohydrates]
            .map(v => Number(v).toFixed(1)).join("|");
        const savedByKey = new Map(local.map(row => [key(row),row]));
        const seen = new Set();
        const foods = [];
        for (const row of [...external,...local]) {
            const id = key(row);
            if (seen.has(id)) continue;
            seen.add(id);
            const stored = savedByKey.get(id);
            foods.push(stored ? {...row, food_id:stored.food_id} : row);
        }
        return {foods, remoteFailed:remote.status === "rejected", localFailed:saved.status === "rejected"};
    },
    list: () => RestClient.request("GET", "/foods"),
    create: data => RestClient.request("POST", "/foods", data),
    update: (id, data) => RestClient.request("PUT", "/foods/" + id, data),
    remove: id => RestClient.request("DELETE", "/foods/" + id)
};

const EntryService = {
    byMeal: id => RestClient.request("GET", "/meal-entries?meal_id=" + Number(id)),
    list: () => RestClient.request("GET", "/meal-entries"),
    create: data => RestClient.request("POST", "/meal-entries", data),
    update: (id, data) => RestClient.request("PUT", "/meal-entries/" + id, data),
    remove: id => RestClient.request("DELETE", "/meal-entries/" + id)
};

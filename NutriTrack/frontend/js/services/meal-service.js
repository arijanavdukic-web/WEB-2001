const MealService = {

    list: () => RestClient.request("GET", "/meals"),
    create: data => RestClient.request("POST", "/meals", data),
    update: (id, data) => RestClient.request("PUT", "/meals/" + id, data),
    remove: id => RestClient.request("DELETE", "/meals/" + id)
};

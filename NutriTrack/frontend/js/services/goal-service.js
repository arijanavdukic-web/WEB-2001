const GoalService = {

    list: () => RestClient.request("GET", "/nutrition-goals"),
    create: data => RestClient.request("POST", "/nutrition-goals", data),
    update: (id, data) => RestClient.request("PUT", "/nutrition-goals/" + id, data),
    remove: id => RestClient.request("DELETE", "/nutrition-goals/" + id)
};

const UserService = {

    list: () => RestClient.request("GET", "/users"),
    create: data => RestClient.request("POST", "/users", data),
    update: (id, data) => RestClient.request("PUT", "/users/" + id, data),
    remove: id => RestClient.request("DELETE", "/users/" + id)
};

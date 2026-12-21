const SummaryService = {

    list: () => RestClient.request("GET", "/daily-summaries"),
    create: data => RestClient.request("POST", "/daily-summaries", data),
    update: (id, data) => RestClient.request("PUT", "/daily-summaries/" + id, data),
    remove: id => RestClient.request("DELETE", "/daily-summaries/" + id)
};

const DiaryService = {log: data => RestClient.request("POST", "/diary", data)};

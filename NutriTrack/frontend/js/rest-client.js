const RestClient = {
    async request(method, path, data) {
        try {
            return await $.ajax({
                method, url: API_URL + path, dataType: "json",
                contentType: "application/json", data: JSON.stringify(data),
                headers: Auth.token ? {Authorization: "Bearer " + Auth.token} : {}
            });
        } catch (response) {
            const message = response.responseJSON?.error || "Could not reach the API. Run START-NUTRITRACK.cmd and open http://localhost:8000/frontend/.";
            if (response.status === 401 && Auth.token && !path.startsWith("/auth/2fa")) Auth.logout();
            if (response.status === 403) $("#notice").text(message);
            throw new Error(message);
        }
    }
};

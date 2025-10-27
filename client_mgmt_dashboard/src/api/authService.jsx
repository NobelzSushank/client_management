import apiClient from "./apiClient";

const authService = {
    login: async (data) => {
        const response = await apiClient.post("/login", data);
        return response.data;
    },
    logout: async () => {
        const response = await apiClient.post("/logout");
        return response.data;
    }
};

export default authService;
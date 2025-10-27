import apiClient from "./apiClient";

const userService = {
    fetchAllUsers: async (query = {}) => {
        const response =  await apiClient.get("/users", {params: query});
        return response.data;
    },
    storeUser: async (data) => {
        const response = await apiClient.post("/users", data);
        return response.data;
    },
    showUser: async (id) => {
        const response = await apiClient.get(`/users/${id}`);
        return response.data;
    },
    updateUser: async (id, data) => {
        const payload = { ...data, _method: "PUT" };
        const response = await apiClient.post(`/users/${id}`, payload);
        return response.data;
    },
    deleteUser: async (id) => {
        const response = await apiClient.delete(`/users/${id}`);
        return response.data;
    }
}

export default userService;
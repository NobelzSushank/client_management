import apiClient from "./apiClient";

const roleService = {
    fetchAllRoles: async (query = {}) => {
        const response =  await apiClient.get("/roles", {params: query});
        return response.data;
    },
    storeRole: async (data) => {
        const response = await apiClient.post("/roles", data);
        return response.data;
    },
    showRole: async (id) => {
        const response = await apiClient.get(`/roles/${id}`);
        return response.data;
    },
    updateRole: async (id, data) => {
        const payload = { ...data, _method: "PUT" };
        const response = await apiClient.post(`/roles/${id}`, payload);
        return response.data;
    },
    deleteRole: async (id) => {
        const response = await apiClient.delete(`/roles/${id}`);
        return response.data;
    }
}

export default roleService;
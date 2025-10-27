import apiClient from "./apiClient";

const leadService = {
    fetchAllLeads: async (query = {}) => {
        const response =  await apiClient.get("/leads", {params: query});
        return response.data;
    },
    storeLead: async (data) => {
        const response = await apiClient.post("/leads", data);
        return response.data;
    },
    showLead: async (id) => {
        const response = await apiClient.get(`/leads/${id}`);
        return response.data;
    },
    updateLead: async (id, data) => {
        const payload = { ...data, _method: "PUT" };
        const response = await apiClient.post(`/leads/${id}`, payload);
        return response.data;
    },
    deleteLead: async (id) => {
        const response = await apiClient.delete(`/leads/${id}`);
        return response.data;
    }
}

export default leadService;
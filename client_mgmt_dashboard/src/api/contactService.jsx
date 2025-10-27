import apiClient from "./apiClient";

const contactService = {
    fetchAllContacts: async (query = {}) => {
        const response =  await apiClient.get("/clients", {params: query});
        return response.data;
    },
    storeContact: async (data) => {
        const response = await apiClient.post("/clients", data);
        return response.data;
    },
    showContact: async (id) => {
        const response = await apiClient.get(`/clients/${id}`);
        return response.data;
    },
    updateContact: async (id, data) => {
        const payload = { ...data, _method: "PUT" };
        const response = await apiClient.post(`/clients/${id}`, payload);
        return response.data;
    },
    deleteContact: async (id) => {
        const response = await apiClient.delete(`/clients/${id}`);
        return response.data;
    },
    importContacts: async (file) => {
        const formData = new FormData();
        formData.append("file", file);

        const response = await apiClient.post("/clients/import-csv", formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
        });

        return response.data;
    },
}

export default contactService;
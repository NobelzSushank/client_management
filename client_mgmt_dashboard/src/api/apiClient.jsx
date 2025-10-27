import axios from "axios";
import { toast } from "react-toastify";

const apiClient = axios.create({
    baseURL: process.env.NEXT_PUBLIC_API_BASE_URL,
    timeout: 10000,
    headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
    },
});

// Add Authorization toke
apiClient.interceptors.request.use(
    (config) => {
        if (typeof window !== "undefined") {
            const token = localStorage.getItem("authToken");
            if (token) config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => Promise.reject(error)
);

apiClient.interceptors.response.use(
    (response) => {
        if (response.status === 201 || response.status === 200) {
            toast.success(response.data.message || "Success!");
        }
        return response;
    },
    (error) => {
        if (!error.response) {
            toast.error("Network error.");
            return Promise.reject(error);
        }

        const { status, data } = error.response;

        switch (status) {
            case 200:
                console.log(data.message);
                break;

            case 201:
                console.log(data.message);
                break;

            case 400:
                toast.error(data.message || "Bad request.");
                break;
            
            case 401:
                toast.error("Invalid credentials. Please login again.");
                localStorage.removeItem("authToken");
                window.location.href = "/";
                break;
            
            case 403:
                if (data?.message) {
                    toast.error(data.message);
                } else {
                    toast.error("Forbidden. You don't have permission to access to this resource.");
                }
                break;
            
            case 404:
                toast.error("Resource not found.");
                break;
            
            case 422:
                if (data.message) {
                    Object.values(data.message).forEach((messages) => {
                        messages.forEach((msg) => toast.error(msg));
                    });
                } else {
                    toast.error(data.message || "Validation failed.");
                }
                break;
            
            case 500:
                toast.error("Internal Server Error. Please try again later.");
                break;
            
            default:
                toast.error("Unexpected error occured.");
                break;
        }

        return Promise.reject(error);
    }
);

export default apiClient;
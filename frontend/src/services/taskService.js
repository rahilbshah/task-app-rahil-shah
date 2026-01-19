import axios from "axios";

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || "http://localhost:8000",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

// Response interceptor for error handling
api.interceptors.response.use(
  (response) => response,
  (error) => {
    console.error("API Error:", error.response?.data || error.message);
    return Promise.reject(error);
  },
);

// Task API Service
export const taskService = {
  getTasks(status = null, page = 1) {
    const params = {};
    if (status) params.status = status;
    if (page) params.page = page;
    return api.get("/api/tasks", { params });
  },

  getTask(id) {
    return api.get(`/api/tasks/${id}`);
  },

  createTask(data) {
    return api.post("/api/tasks", data);
  },

  updateTask(id, data) {
    return api.put(`/api/tasks/${id}`, data);
  },

  deleteTask(id) {
    return api.delete(`/api/tasks/${id}`);
  },
};

export default api;

import authService from "@/api/authService";
import { createAsyncThunk, createSlice } from "@reduxjs/toolkit";

export const loginUser = createAsyncThunk("auth/loginUser", async (credentials, { rejectWithValue }) => {
    try {
        const data = await authService.login(credentials);

        if (data.data.access_token) {
            localStorage.setItem("authToken", data.data.access_token);
            localStorage.setItem("isAuth", true);
        }
        return data;
    } catch (error) {
        return rejectWithValue(error.response?.data || "Login Failed.");
    }
});

export const logoutUser = createAsyncThunk("auth/logoutUser", async (_, { rejectWithValue }) => {
    try {
        const response = await authService.logout();

        localStorage.removeItem("authToken");
        localStorage.removeItem("isAuth");

        return response.data;
    } catch (error) {
        return rejectWithValue(error.response?.data || "Logout Failed.");
    }
});

export const authSlice = createSlice({
    name: "auth",
    initialState: {
        users: null,
        token: typeof window !== "undefined" ? localStorage.getItem("authToken") : null,
        isAuth: typeof window !== "undefined" ? localStorage.getItem("isAuth") : false,
        loading: false,
    },
    reducers: {
        handleLogin: (state, action) => {
            state.isAuth = true;
            // Save is auth in localstorage
            if (typeof window !== "undefined") {
                window?.localStorage.setItem("isAuth", JSON.stringify(state.isAuth));
            }

            toast.success("Login Successfully!");
        },
        handleLogout: (state, action) => {
            state.isAuth = false;
            state.token = null;
            if (typeof window !== "undefined") {
                localStorage.removeItem("authToken");
                localStorage.removeItem("isAuth");
            }
            toast.success("Logged out successfully.");
        },
    },
    extraReducers: (builder) => {
        builder
            .addCase(loginUser.pending, (state) => {
                state.loading = true;
                state.isAuth = false;
            })
            .addCase(loginUser.fulfilled, (state, action) => {
                state.loading = false;
                state.isAuth = true;
                state.token = action.payload.data.access_token;
            })
            .addCase(loginUser.rejected, (state) => {
                state.loading = false;
                state.isAuth = false;
            })
            .addCase(logoutUser.pending, (state) => {
                state.loading = true;
            })
            .addCase(logoutUser.fulfilled, (state) => {
                state.loading = false;
                state.isAuth = false;
                state.token = null;
            })
            .addCase(logoutUser.rejected, (state) => {
                state.loading = false;
            });
    }
});

export const {handleLogin, handleLogout} = authSlice.actions;
export default authSlice.reducer;
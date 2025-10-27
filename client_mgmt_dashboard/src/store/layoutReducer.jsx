import themeConfig from "@/configs/themeConfig";
import { createSlice } from "@reduxjs/toolkit";

const initialState = {
    darkMode: themeConfig.layout.darkMode,
    isSidebarHover: themeConfig.layout.isSidebarHover,
    isCollapsed: themeConfig.layout.isCollapsed,
    isMobileSidebar: themeConfig.layout.isMobileSidebar,
    sidebarWidth: themeConfig.layout.sidebarWidth,
    miniSidebarWidth: themeConfig.layout.miniSidebarWidth,
    topbarHeight: themeConfig.layout.topbarHeight,
};

export const layoutSlice = createSlice({
    name: "layout",
    initialState,
    reducers: {
        // handle dark mode
        handleDarkMode: (state, action) => {
            state.darkMode = action.payload;
            if (typeof window !== "undefined") {
                window?.localStorage.setItem("darkMode", action.payload);
            }
        },
        // handle sidebar hover
        handleSidebarHover: (state, action) => {
            state.isSidebarHover = action.payload;
        },
        // handle sidebar collapsed
        handleSidebarCollapsed: (state, action) => {
            state.isCollapsed = action.payload;
            if (typeof window !== "undefined") {
                window?.localStorage.setItem(
                    "sidebarCollapsed",
                    action.payload
                );
            }
        },
        // handle mobile sidebar
        handleMobileSidebar: (state, action) => {
            state.isMobileSidebar = action.payload;
        },
        // handle sidebar width
        handleSidebarWidth: (state, action) => {
            state.sidebarWidth = action.payload;
        },
        // handle mini sidebar width
        handleMiniSidebarWidth: (state, action) => {
            state.miniSidebarWidth = action.payload;
        },
        // handle topbar height
        handleTopbarHeight: (state, action) => {
            state.topbarHeight = action.payload;
        },
    }
});

export const {
    handleDarkMode,
    handleSidebarHover,
    handleSidebarCollapsed,
    handleMobileSidebar,
    handleSidebarWidth,
    handleMiniSidebarWidth,
    handleTopbarHeight,
} = layoutSlice.actions;

export default layoutSlice.reducer;
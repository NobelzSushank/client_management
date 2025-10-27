const themeConfig = {
    app: {
        name: process.env.NEXT_PUBLIC_APP_NAME
    },
    layout: {
        darkMode: false,
        isSidebarHover: false,
        isCollapsed: "full-sidebar",
        isMobileSidebar: false,
        sidebarWidth: 320,
        miniSidebarWidth: 87,
        topbarHeight: 70,
    },
};

export default themeConfig;
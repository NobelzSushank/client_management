import { Sidebar, SidebarItemGroup, SidebarItems } from "flowbite-react";
import SimpleBar from "simplebar-react";
import SidebarContent from "./SidebarContent";
import React from "react";
import { Icon } from "@iconify/react";
import NavCollapse from "./NavCollapse";
import NavItems from "./NavItem";

const MobileSidebar = () => {
    return (
        <>
            <div className="flex">
                <Sidebar
                    className="fixed menu-sidebar pt-6 bg-white dark:bg-darkgray z-[10]"
                >
                    <SimpleBar className="h-[calc(100vh_-_100px)]">
                        <SidebarItems className="px-4">
                            <SidebarItemGroup className="sidebar-nav">
                                {SidebarContent.map((item, index) => (
                                    <React.Fragment key={index}>
                                        <h5 className="text-link font-semibold text-sm caption">
                                            <span className="hide-menu">{item.heading}</span>
                                        </h5>
                                        <Icon
                                            icon="solar:menu-dots-bold"
                                            className="text-ld block mx-auto mt-6 leading-6 dark:text-opacity-60 hide-icon"
                                            height={18}
                                        />

                                        {item.children?.map((child, index) => (
                                            <React.Fragment key={child.id && index}>
                                                {child.children ? (
                                                    <div className="collpase-items">
                                                        <NavCollapse item={child} />
                                                    </div>
                                                ) : (
                                                    <NavItems item={child} />
                                                )}
                                            </React.Fragment>
                                        ))}
                                    </React.Fragment>
                                ))}
                            </SidebarItemGroup>
                        </SidebarItems>
                    </SimpleBar>
                </Sidebar>
            </div>
        </>
    );
};

export default MobileSidebar;
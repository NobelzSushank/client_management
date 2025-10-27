import React from "react";
import { Icon } from "@iconify/react";
import { HiOutlineChevronDown } from "react-icons/hi";
import { twMerge } from "tailwind-merge";
import { usePathname } from "next/navigation";
import NavItems from "./NavItem";
import { SidebarCollapse, SidebarItemGroup, theme } from "flowbite-react";

const NavCollapse = ({ item }) => {
  const pathname = usePathname();
  const activeDD = item.children?.find((t) => t.url === pathname);

  return (
    <>
      <SidebarCollapse
        label={item.name}
        open={activeDD ? true : false}
        icon={() => <Icon icon={item.icon} height={18} />}
        className={`${activeDD ? '!text-primary bg-lightprimary ' : ''} collapse-menu`}
        renderChevronIcon={(theme, open) => {
          const IconComponent = open
            ? HiOutlineChevronDown
            : HiOutlineChevronDown;
          return (
            <div className="flex items-center" >
              <IconComponent
              aria-hidden
              className={`${twMerge(theme.label.icon.open[open ? "on" : "off"])} drop-icon order-3 text-base`}
            />
            </div>
      
          );
        }}
    >
            {item.children && (
                <SidebarItemGroup className="sidebar-dropdown">
                    {item.children.map((child) => (
                        <React.Fragment key={child.id}>
                            {
                                child.children ? (
                                    <NavCollapse item={child} />
                                ) : (
                                    <NavItems item={child} />
                                )
                            }
                        </React.Fragment>
                    ))}
                </SidebarItemGroup>
            )}
        </SidebarCollapse>
    </>
  );
};

export default NavCollapse;

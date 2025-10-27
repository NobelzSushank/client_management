'use client';

import React from 'react'
import { Sidebar, SidebarItemGroup, SidebarItems } from 'flowbite-react';
import SimpleBar from 'simplebar-react';
import { menuItems } from '@/constants/data';
import SidebarContent from './SidebarContent';
import { Icon } from '@iconify/react';
import NavCollapse from './NavCollapse';
import NavItem from './NavItem';

const SidebarLayout = () => {
  return (
    <>
     <div className="xl:block hidden">
        <div className="flex">
            <Sidebar className="fixed menu-sidebar pt-6 bg-white dark:bg-darkgray z-[10]">
                <SimpleBar className="h-[calc(100vh_-_120px)]">
                    <SidebarItems className="px-4">
                        <SidebarItemGroup className='sidebar-nav'>
                            {SidebarContent.map((item, index) => (
                                <React.Fragment key={index}>
                                    <h5 className='text-link font-semibold text-sm caption'>
                                        <span className='hide-menu'>{item.heading}</span>
                                    </h5>
                                    <Icon
                                        icon="solar:menu-dots-bold"
                                        height={18}
                                        className='text-ld block mx-auto mt-6 leading-6 dark:text-opacity-60 hide-icon'
                                    />
                                    {
                                        item.children?.map((child, childIndex) => (
                                            <React.Fragment key={childIndex}>
                                                {child.children ? (
                                                    <div className="collpase-items">
                                                        <NavCollapse item={child} />
                                                    </div>
                                                ) : (
                                                    <NavItem item={child} />
                                                )}
                                            </React.Fragment>
                                        ))
                                    }
                                </React.Fragment>
                            ))}
                        </SidebarItemGroup>
                    </SidebarItems>
                </SimpleBar>
            </Sidebar>
        </div>
     </div>
    </>
  )
}

export default SidebarLayout
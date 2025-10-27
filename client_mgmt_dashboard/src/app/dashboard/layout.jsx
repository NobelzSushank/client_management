'use client';

import Header from '@/components/partials/header/Header'
import SidebarLayout from '@/components/partials/sidebar/Sidebar';
import Topbar from '@/components/partials/topbar/Topbar'
import { useRouter } from 'next/navigation'
import React, { useEffect } from 'react'
import { useSelector } from 'react-redux'
import { Flip, ToastContainer } from 'react-toastify';

const layout = ({ children }) => {
    const { isAuth } = useSelector((state) => state.auth);
    const router = useRouter();

    useEffect(() => {
        if (!isAuth) {
            router.push("/");
        }
    }, [isAuth]);

    return (
        <>
            <Topbar />
            <div className="flex w-full bg-lightgray min-h-[calc(100vh_-_65px)]">
                <div className="page-wrapper flex w-full">
                    <SidebarLayout />
                    <div className="page-wrapper-sub flex flex-col w-full ">                        
                        <Header />
                        <div className={`h-100`}>
                            <div className={`w-full`}>
                                <div className="container py-30">
                                    {children}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ToastContainer
                position="top-right"
                autoClose={5000}
                hideProgressBar={false}
                newestOnTop={false}
                closeOnClick
                pauseOnFocusLoss
                draggable
                pauseOnHover
                theme="light"
                transition={Flip}
            />
        </>
    )
}

export default layout
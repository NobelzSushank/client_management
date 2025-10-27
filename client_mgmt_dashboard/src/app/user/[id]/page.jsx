"use client";

import React from "react";
import { Icon } from "@iconify/react";
import UserForm from "../forms/UserForm";

const UserEditPage = () => {

    return (
        <>
            <div className="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
                <div className="flex justify-between items-center mb-2">
                    <h2 className="text-2xl font-semibold flex items-center gap-2">
                        <Icon icon="mdi-light:account" width="24" height="24" />
                        Edit User
                    </h2>
                </div>
                <hr className="mb-6 mt-0" />
                <UserForm />
            </div>
        </>
    );
};

export default UserEditPage;

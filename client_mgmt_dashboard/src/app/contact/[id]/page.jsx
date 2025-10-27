"use client";

import React from "react";
import { Icon } from "@iconify/react";
import LeadForm from "../forms/ContactForm";

const ContactEditPage = () => {

    return (
        <>
            <div className="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
                <div className="flex justify-between items-center mb-2">
                    <h2 className="text-2xl font-semibold flex items-center gap-2">
                        <Icon icon="mdi:contact-outline" width="24" height="24" />
                        Edit Contact
                    </h2>
                </div>
                <hr className="mb-6 mt-0" />
                <LeadForm />
            </div>
        </>
    );
};

export default ContactEditPage;

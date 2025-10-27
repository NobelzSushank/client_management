import { Icon } from '@iconify/react';
import React from 'react'
import ContactForm from '../forms/ContactForm';

const ContactCreatePage = () => {
    return (
        <>
            <div className="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
                <div className="flex justify-between items-center mb-2">
                    <h2 className="text-2xl font-semibold flex items-center gap-2">
                        <Icon icon="mdi:contact-outline" width="24" height="24" />
                        New Contact
                    </h2>
                </div>
                <hr className="mb-6 mt-0" />
                <ContactForm />
            </div>
        </>  
    );
}

export default ContactCreatePage
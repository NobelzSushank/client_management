'use client';


import { useRouter } from 'next/navigation';
import React, { useEffect, useRef, useState } from 'react'
import { toast } from 'react-toastify';
import 'simple-datatables/dist/style.css';
import 'simple-datatables/dist/editing.css';
import 'simple-datatables/dist/column_filter.css';
import 'simple-datatables/dist/module.js'
import { Button } from 'flowbite-react';
import Link from 'next/link';
import contactService from '@/api/contactService';


let DataTable, exportCSV;

const ContactPageDuplicate = () => {
    const tableRef = useRef(null);
    const dataTable = useRef(null);
    const router = useRouter();
    const [contacts, setContacts] = useState([]);

    const fetchContacts = async () => {
        try {
            const res = await contactService.fetchAllContacts({ __eq_is_duplicate: 1 });
            setContacts(res.data);
        } catch (error) {
            console.log("CONTACT ERROR: ", error)
            toast.error("Failed to fetch contacts.");
        }
    }

    useEffect(() => {
        fetchContacts()
    }, []);

    useEffect(() => {
        const initTable = async () => {
            if (!contacts.length || !tableRef.current) return;

            if (!DataTable) {
                const module = await import('simple-datatables');
                DataTable = module.DataTable;
                exportCSV = module.exportCSV;
            }

            if (dataTable.current) {
                dataTable.current.destroy();
                dataTable.current = null;
            }

            await new Promise(r => setTimeout(r, 50));

            dataTable.current = new DataTable(tableRef.current, {
                searchable: true,
                fixedHeight: true,
                perPageSelect: [1, 5, 10, 25, 50],
                perPage: 10,
                labels: {
                    placeholder: "Search...",
                    perPage: "entries per page",
                    noRows: "No contacts found",
                    info: "Showing {start} to {end} of {rows} contacts",
                },
            });

            const exportBtn = document.getElementById("export-csv");
            if (exportBtn) {
                exportBtn.onclick = () => exportCSV(dataTable.current, { download: true });
            }

            rebindActionButtons();
        };

        const rebindActionButtons = () => {
            const editButtons = document.querySelectorAll('[data-edit]');
            const deleteButtons = document.querySelectorAll('[data-delete]');

            editButtons.forEach(btn => {
                btn.onclick = () => handleEdit(btn.getAttribute('data-edit'));
            });

            deleteButtons.forEach(btn => {
                btn.onclick = () => handleDelete(btn.getAttribute('data-delete'));
            });
        };

        initTable();

        return () => {
            if (dataTable.current) {
                dataTable.current.destroy();
                dataTable.current = null;
            }
        };

    }, [contacts]);

    const handleDelete = async (id) => {
        const confirmDelete = window.confirm("Are you sure you want to delete this contact?");
        if (!confirmDelete) return;

        try {
            if (dataTable.current) {
                dataTable.current.destroy();
                dataTable.current = null;
            }

            await contactService.deleteContact(id);
            window.location.reload();            
            
        } catch (error) {
            console.log("ERROR : ", error);
        }
    };

    const handleEdit = (id) => {
        router.push(`/contact/${id}`);
    }

    return (
        <>
        <div className="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
            <div className="flex justify-between items-center mb-2">
                <h2 className="text-2xl font-semibold flex items-center gap-2">Contact List</h2>
                <div className="flex gap-2">                    
                    <Button as={Link} href='/contact' id="create-contact" className="text-sm text-white bg-primary hover:bg-blue-600 transition">All Contact</Button>
                    <Button id="export-csv" className="text-sm text-white bg-primary hover:bg-blue-600 transition">Export CSV</Button>
                </div>
            </div>
            <hr className="mb-6 mt-0" />
            <div className="overflow-x-auto">
                {contacts.length > 0 ? (
                    <table key={contacts.length} ref={tableRef} className='min-w-full table-auto border text-sm text-left text-gray-600'>
                        <thead className='bg-gray-100 text-gray-100 uppercase text-xs'>
                            <tr>
                                <th className="px-4 py-3 border">Company</th>
                                <th className="px-4 py-3 border">Email</th>
                                <th className="px-4 py-3 border">Mobile No.</th>
                                <th className="px-4 py-3 border">Created At</th>
                                <th className="px-4 py-3 border text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {
                            (contacts?.map((contact) => (
                                <tr key={contact.id} className='hover:bg-gray-50'>
                                    <td className='px-4 py-3 border'>{contact.company}</td>
                                    <td className='px-4 py-3 border'>{contact.email}</td>
                                    <td className='px-4 py-3 border'>{contact.phone_no}</td>
                                    <td className='px-4 py-3 border'>{contact.created_at}</td>
                                    <td className="px-4 py-3 border text-center space-x-2">
                                        <React.Fragment>
                                            <button
                                                data-edit={contact.id}
                                                className='px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition'
                                            >Edit</button>
                                            <button
                                                data-delete={contact.id}
                                                className='px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600 transition'
                                            >Delete</button>
                                        </React.Fragment>
                                    </td>
                                </tr>
                            ))
                        )}
                        </tbody>
                    </table>
                ) : (
                    <p className='items-center'>No contacts found.</p>
                )}
            </div>
        </div>
        </>
    );
}

export default ContactPageDuplicate;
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
import leadService from '@/api/leadService';


let DataTable, exportCSV;

const LeadPage = () => {
    const tableRef = useRef(null);
    const dataTable = useRef(null);
    const router = useRouter();
    const [leads, setLeads] = useState([]);

    const fetchLeads = async () => {
        try {
            const res = await leadService.fetchAllLeads();
            setLeads(res.data);
        } catch (error) {
            toast.error("Failed to fetch leads.");
        }
    }

    useEffect(() => {
        fetchLeads()
    }, []);

    useEffect(() => {
        const initTable = async () => {
            if (!leads.length || !tableRef.current) return;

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
                    noRows: "No leads found",
                    info: "Showing {start} to {end} of {rows} leads",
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

    }, [leads]);

    const handleDelete = async (id) => {
        const confirmDelete = window.confirm("Are you sure you want to delete this lead?");
        if (!confirmDelete) return;

        try {
            if (dataTable.current) {
                dataTable.current.destroy();
                dataTable.current = null;
            }
            await leadService.deleteLead(id);
            window.location.reload();            
            
        } catch (error) {
            console.log("ERROR : ", error);
        }
    };

    const handleEdit = (id) => {
        router.push(`/lead/${id}`);
    }

    

    return (
        <div className="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
            <div className="flex justify-between items-center mb-2">
                <h2 className="text-2xl font-semibold flex items-center gap-2">Lead List</h2>
                <div className="flex gap-2">
                    <Button as={Link} href='/lead/create' id="create-lead" className="text-sm text-white bg-primary hover:bg-blue-600 transition">New Lead</Button>
                    <Button id="export-csv" className="text-sm text-white bg-primary hover:bg-blue-600 transition">Export CSV</Button>
                </div>
            </div>
            <hr className="mb-6 mt-0" />
            <div className="overflow-x-auto">
                {leads.length > 0 ? (
                    <table key={leads.length} ref={tableRef} className='min-w-full table-auto border text-sm text-left text-gray-600'>
                        <thead className='bg-gray-100 text-gray-100 uppercase text-xs'>
                            <tr>
                                <th className="px-4 py-3 border">Company</th>
                                <th className="px-4 py-3 border">Status</th>
                                <th className="px-4 py-3 border">Created At</th>
                                <th className="px-4 py-3 border text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {
                            (leads?.map((lead) => (
                                <tr key={lead.id} className='hover:bg-gray-50'>
                                    <td className='px-4 py-3 border'>{lead.company}</td>
                                    <td className='px-4 py-3 border'>{lead.status === 'new' ? (
                                        <span className="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 inset-ring inset-ring-green-500/20">New</span>
                                    ) : (
                                        <span className="inline-flex items-center rounded-md bg-red-400/10 px-2 py-1 text-xs font-medium text-red-400 inset-ring inset-ring-red-400/20">Attempted</span>
                                    )}
                                    </td>
                                    <td className='px-4 py-3 border'>{lead.created_at}</td>
                                    <td className="px-4 py-3 border text-center space-x-2">
                                        <React.Fragment>
                                            <button
                                                data-edit={lead.id}
                                                className='px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition'
                                            >Edit</button>
                                            <button
                                                data-delete={lead.id}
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
                    <p className='items-center'>No leads found.</p>
                )}
            </div>
        </div>
    );
}

export default LeadPage
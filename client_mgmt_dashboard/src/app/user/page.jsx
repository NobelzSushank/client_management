'use client';


import userService from '@/api/userService';
import { useRouter } from 'next/navigation';
import React, { useEffect, useRef, useState } from 'react'
import { toast } from 'react-toastify';
import 'simple-datatables/dist/style.css';
import 'simple-datatables/dist/editing.css';
import 'simple-datatables/dist/column_filter.css';
import 'simple-datatables/dist/module.js'
import { Button } from 'flowbite-react';
import Link from 'next/link';


let DataTable, exportCSV;

const UserPage = () => {
    const tableRef = useRef(null);
    const dataTable = useRef(null);
    const router = useRouter();
    const [users, setUsers] = useState([]);

    const fetchUsers = async () => {
        try {
            const res = await userService.fetchAllUsers();
            setUsers(res.data);
        } catch (error) {
            toast.error("Failed to fetch users.");
        }
    }

    useEffect(() => {
        fetchUsers()
    }, []);

    useEffect(() => {
        const initTable = async () => {
            if (!users.length || !tableRef.current) return;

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
                    noRows: "No users found",
                    info: "Showing {start} to {end} of {rows} users",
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

    }, [users]);

    const handleDelete = async (id) => {
        const confirmDelete = window.confirm("Are you sure you want to delete this user?");
        if (!confirmDelete) return;

        try {
            await userService.deleteUser(id);
            toast.success("User deleted successfully")
            setUsers((prev) => prev.filter((u) => u.id !== id));
        } catch (error) {
            console.log("ERROR : ", error);
        }
    };

    const handleEdit = (id) => {
        router.push(`/user/${id}`);
    }

    return (
        <div className="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow-md">
            <div className="flex justify-between items-center mb-2">
                <h2 className="text-2xl font-semibold flex items-center gap-2">Users List</h2>
                <div className="flex gap-2">
                    <Button as={Link} href='/user/create' id="create-user" className="text-sm text-white bg-primary hover:bg-blue-600 transition">New User</Button>
                    <Button id="export-csv" className="text-sm text-white bg-primary hover:bg-blue-600 transition">Export CSV</Button>
                </div>
            </div>
            <hr className="mb-6 mt-0" />
            <div className="overflow-x-auto">
                {users.length > 0 && (
                    <table ref={tableRef} className='min-w-full table-auto border text-sm text-left text-gray-600'>
                        <thead className='bg-gray-100 text-gray-100 uppercase text-xs'>
                            <tr>
                                <th className="px-4 py-3 border">Username</th>
                                <th className="px-4 py-3 border">Fullname</th>
                                <th className="px-4 py-3 border">Email</th>
                                <th className="px-4 py-3 border">Phone No.</th>
                                <th className="px-4 py-3 border">Date Of Birth</th>
                                <th className="px-4 py-3 border">Role</th>
                                <th className="px-4 py-3 border">Status</th>
                                <th className="px-4 py-3 border text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {users.map((user) => (
                                <tr key={user.id} className='hover:bg-gray-50'>
                                    <td className='px-4 py-3 border'>{user.name}</td>
                                    <td className='px-4 py-3 border'>{user.first_name} {user.last_name}</td>
                                    <td className='px-4 py-3 border'>{user.email}</td>
                                    <td className='px-4 py-3 border'>{user.phone_no}</td>
                                    <td className='px-4 py-3 border'>{new Date(user.dob).toLocaleDateString()}</td>
                                    <td className='px-4 py-3 border'>{user?.role?.name}</td>
                                    <td className='px-4 py-3 border'>{user.status === 'active' ? (
                                        <span className="inline-flex items-center rounded-md bg-green-400/10 px-2 py-1 text-xs font-medium text-green-400 inset-ring inset-ring-green-500/20">Active</span>
                                    ) : (
                                        <span className="inline-flex items-center rounded-md bg-red-400/10 px-2 py-1 text-xs font-medium text-red-400 inset-ring inset-ring-red-400/20">Inactive</span>
                                    )}
                                    </td>
                                    <td className="px-4 py-3 border text-center space-x-2">
                                        {user.email !== 'admin@example.com' ? (
                                            <React.Fragment>
                                                <button
                                                    data-edit={user.id}
                                                    className='px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition'
                                                >Edit</button>
                                                <button
                                                    data-delete={user.id}
                                                    className='px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600 transition'
                                                >Delete</button>
                                            </React.Fragment>
                                        ) : (
                                            "Cannot Edit or Delete Admin user."
                                        )
                                        }

                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                )}
            </div>
        </div>
    );
}

export default UserPage
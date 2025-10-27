'use client';


import React, { useEffect, useState } from 'react';
import { useFormik } from 'formik';
import * as yup from 'yup';
import roleService from '@/api/roleService';
import { useParams, useRouter } from 'next/navigation';
import { Button, Label, Textarea, TextInput } from 'flowbite-react';
import { Editor } from "primereact/editor";

const RoleForm = () => {
    const router = useRouter();
    const [loading, setLoading] = useState(true);
    const {id} = useParams();
    const roleId = id;

    const validationSchema = yup.object({
        name: yup.string().required("Name is required"),
        description: yup.string().required("Description is required.")
    });

    const formik = useFormik({
        initialValues: {
            name: "",
            description: ""
        },
        validationSchema: validationSchema,
        onSubmit: async (values, { setSubmitting }) => {
            try {
                if (roleId) {
                    await roleService.updateRole(roleId, values);
                } else {
                    await roleService.storeRole(values);
                }
                router.push("/role");
            } catch (error) {
                console.error("Update failed:", error);
            } finally {
                setSubmitting(false);
            }
        }
    });

    useEffect(() => {
        const fetchData = async () => {
            try {
                if (roleId) {
                    const rolesData = await roleService.showRole(roleId);
                    formik.setValues({
                        name: rolesData.data.name,
                        description: rolesData.data.description
                    });
                }
            } catch (error) {
                console.error("Error loading roles:", error);
            } finally {
                setLoading(false);
            }
        };

        fetchData();
    }, [roleId]);

    if (loading) return <p className="text-center py-8">Loading role data...</p>;

    return (
        <>
            <form className="grid grid-cols-1 gap-6" onSubmit={formik.handleSubmit}>
                <div className="mb-4">
                    <div className="mb-2 block">
                        <Label htmlFor="name" value="Name" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name="name"
                        id="name"
                        type="text"
                        sizing='md'
                        className='form-control'
                        placeholder="Enter name"
                        value={formik.values.name}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.name && formik.errors.name ? "failure" : "gray"}
                        helperText={
                            formik.touched.name && formik.errors.name ? (
                                <span className="text-red-500 text-sm">{formik.errors.name}</span>
                            ) : null
                        }
                        required
                    />
                </div>
                <div className="mb-4">
                    <div className="mb-2 block">
                        <Label htmlFor="description" value="Description" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <Editor
                        value={formik.values.description}
                        onTextChange={(e) => formik.setFieldValue("description", e.htmlValue)}
                        style={{ height: '320px' }}
                    />
                    
                </div>
                <div className="flex justify-end mt-6">
                    <Button
                        type='submit'
                        disabled={formik.isSubmitting}
                        className="w-full text-white bg-primary px-4 py-2 transition">
                        {formik.isSubmitting ? "Saving..." : (roleId ? "Update Role" : "Create Role")}
                    </Button>

                </div>
            </form>
        </>
    )
}

export default RoleForm
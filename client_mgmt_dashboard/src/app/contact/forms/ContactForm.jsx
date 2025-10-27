'use client';

import contactService from '@/api/contactService';
import userService from '@/api/userService';
import DottedDivider from '@/components/ui/DottedDivider';
import { Button, Label, Select, TextInput } from 'flowbite-react'
import { useFormik } from 'formik';
import { useParams, useRouter } from 'next/navigation';
import { Editor } from 'primereact/editor';
import React, { useEffect, useState } from 'react'
import * as yup from 'yup';

const ContactForm = () => {
    const router = useRouter();
    const {id} = useParams();
    const contactId = id;

    const [loading, setLoading] = useState(true);
    const [users, setUsers] = useState([]);

    const validationSchema = yup.object({
        staff_id: yup.string().required("Staff is required."),
        pc_suffix: yup.string().required("Please select salutation."),
        pc_firstname: yup.string().min(2).max(255).required("First name is required"),
        pc_lastname: yup.string().min(2).max(255).required("Last name is required"),
        company: yup.string().min(2).max(255).required("Company is required"),
        email: yup.string().email("Invalid email").required("Email is required"),
        phone_no: yup.string().min(7).max(15).required("Mobile Number is required"),
        website: yup.string().min(2).max(255).nullable(),
        remarks: yup.string().max(10000).nullable(),
        address: yup.object({
            address_line_1: yup.string().required("Address Line 1 is required"),
            address_line_2: yup.string().nullable(),
            city: yup.string().required("City is required"),
            state: yup.string().required("State is required"),
            country: yup.string().required("Country is required"),
            zip_code: yup.string().required("Zip Code is required"),
        }),
        
    });

    const formik = useFormik({
        initialValues: {
            staff_id: "",
            pc_suffix: "",
            pc_firstname: "",
            pc_lastname: "",
            company: "",
            email: "",
            phone_no: "",
            website: "",
            remarks: "",
            address: {
                address_line_1: "",
                address_line_2: "",
                city: "",
                state: "",
                country: "",
                zip_code: "",
            }
        },
        validationSchema: validationSchema,
        onSubmit: async (values, { setSubmitting }) => {
            try {
                if (contactId) {
                    await contactService.updateContact(contactId, values);
                } else {
                    await contactService.storeContact(values);
                }
                router.push("/contact");
            } catch (error) {
                console.error("Update failed:", error);
            } finally {
                setSubmitting(false);
            }
        },
    });

    useEffect(() => {
        const fetchData = async () => {
            try {
                if (contactId) {
                    const [contactData, usersData] = await Promise.all([
                        contactService.showContact(contactId),
                        userService.fetchAllUsers(),
                    ]);
                    formik.setValues({
                        staff_id: contactData.data.staff_id || "",
                        pc_suffix: contactData.data.pc_suffix || "",
                        pc_firstname: contactData.data.pc_firstname || "",
                        pc_lastname: contactData.data.pc_lastname || "",
                        company: contactData.data.company || "",
                        email: contactData.data.email || "",
                        phone_no: contactData.data.phone_no || "",
                        website: contactData.data.website || "",
                        remarks: contactData.data.remarks || "",
                        address: {
                            address_line_1: contactData.data?.address?.address_line_1 || "",
                            address_line_2: contactData.data?.address?.address_line_2 || "",
                            city: contactData.data?.address?.city || "",
                            state: contactData.data?.address?.state || "",
                            country: contactData.data?.address?.country || "",
                            zip_code: contactData.data?.address?.zip_code || "",
                        },
                    });
                    setUsers(usersData.data || usersData);
                } else {
                    const usersData = await userService.fetchAllUsers();
                    setUsers(usersData.data || usersData);
                }

            } catch (error) {
                console.error("Error loading user or roles:", error);
            } finally {
                setLoading(false);
            }
        };

        fetchData();
    }, [contactId]);

    if (loading) return <p className="text-center py-8">Loading contact data...</p>;

    return (
        <>
            <form className="grid grid-cols-1 md:grid-cols-12 gap-6" onSubmit={formik.handleSubmit}>
                <div className="mb-4 col-span-11 md:col-span-6">
                    <div className="mb-2 block">
                        <Label htmlFor="staff" value="Staff" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <Select
                        name="staff_id"
                        id="staff"
                        sizing='md'
                        className="form-control"
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        value={formik.values.staff_id}
                        color={formik.touched.staff_id && formik.errors.staff_id ? "failure" : "gray"}
                        helperText={
                            formik.touched.staff_id && formik.errors.staff_id ? (
                                <span className="text-red-500 text-sm">{formik.errors.staff_id}</span>
                            ) : null
                        }
                        required
                    >
                        <option value="">Select Staff</option>
                        {users.map((user) => (
                            <option key={user.id} value={user.id}>
                                {user.name}
                            </option>
                        ))}
                    </Select>
                </div>
                <div className="mb-4 col-span-11 md:col-span-6">
                    <div className="mb-2 block">
                        <Label htmlFor="company" value="Company Name" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name="company"
                        id="company"
                        type="text"
                        sizing='md'
                        className='form-control'
                        placeholder="Enter company"
                        value={formik.values.company}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.company && formik.errors.company ? "failure" : "gray"}
                        helperText={
                            formik.touched.company && formik.errors.company ? (
                                <span className="text-red-500 text-sm">{formik.errors.company}</span>
                            ) : null
                        }
                        required
                    />
                </div>
                <div className='mb-4 col-span-11 md:col-span-4'>
                    <div className="mb-2 block">
                        <Label htmlFor="email" value='Email' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='email'
                        id='email'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter email"
                        value={formik.values.email}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.email && formik.errors.email ? "failure" : "gray"}
                        helperText={
                            formik.touched.email && formik.errors.email ? (
                                <span className="text-red-500 text-sm">{formik.errors.email}</span>
                            ) : null
                        }
                    />
                </div>
                <div className='mb-4 col-span-11 md:col-span-4'>
                    <div className="mb-2 block">
                        <Label htmlFor="phone_no" value='Mobile Number' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='phone_no'
                        id='phone_no'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter mobile number"
                        value={formik.values.phone_no}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.phone_no && formik.errors.phone_no ? "failure" : "gray"}
                        helperText={
                            formik.touched.phone_no && formik.errors.phone_no ? (
                                <span className="text-red-500 text-sm">{formik.errors.phone_no}</span>
                            ) : null
                        }
                    />
                </div>
                <div className='mb-4 col-span-11 md:col-span-4'>
                    <div className="mb-2 block">
                        <Label htmlFor="website" value='Website' />
                    </div>
                    <TextInput
                        name='website'
                        id='website'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter website"
                        value={formik.values.website}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.website && formik.errors.website ? "failure" : "gray"}
                        helperText={
                            formik.touched.website && formik.errors.website ? (
                                <span className="text-red-500 text-sm">{formik.errors.website}</span>
                            ) : null
                        }
                    />
                </div>
                
                <div className="mb-4 col-span-11 md:col-span-12">
                    <div className="mb-2 block">
                        <Label htmlFor="remarks" value="Remarks" />
                    </div>
                    <Editor
                        value={formik.values.remarks}
                        onTextChange={(e) => formik.setFieldValue("remarks", e.htmlValue)}
                        style={{ height: '320px' }}
                    />
                    
                </div>

                <div className='mb-4 col-span-11 md:col-span-12'>
                    <DottedDivider text="Primary Contact" />
                </div>
                <div className='mb-4 col-span-11 md:col-span-4'>
                    <div className="mb-2 block">
                        <Label htmlFor="pc_suffix" value='Salutation' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <Select
                        name="pc_suffix"
                        id="pc_suffix"
                        sizing='md'
                        className="form-control"
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        value={formik.values.pc_suffix}
                        color={formik.touched.pc_suffix && formik.errors.pc_suffix ? "failure" : "gray"}
                        helperText={
                            formik.touched.pc_suffix && formik.errors.pc_suffix ? (
                                <span className="text-red-500 text-sm">{formik.errors.pc_suffix}</span>
                            ) : null
                        }
                        required
                    >
                        <option value="">Select Salutation</option>
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Ms">Ms</option>
                        <option value="Dr">Dr</option>
                    </Select>
                </div>
                <div className='mb-4 col-span-11 md:col-span-4'>
                    <div className="mb-2 block">
                        <Label htmlFor="pc_firstname" value='First Name' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='pc_firstname'
                        id='pc_firstname'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter first name"
                        value={formik.values.pc_firstname}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.pc_firstname && formik.errors.pc_firstname ? "failure" : "gray"}
                        helperText={
                            formik.touched.pc_firstname && formik.errors.pc_firstname ? (
                                <span className="text-red-500 text-sm">{formik.errors.pc_firstname}</span>
                            ) : null
                        }
                    />
                </div>
                <div className='mb-4 col-span-11 md:col-span-4'>
                    <div className="mb-2 block">
                        <Label htmlFor="pc_lastname" value='Last Name' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='pc_lastname'
                        id='pc_lastname'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter last name"
                        value={formik.values.pc_lastname}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.pc_lastname && formik.errors.pc_lastname ? "failure" : "gray"}
                        helperText={
                            formik.touched.pc_lastname && formik.errors.pc_lastname ? (
                                <span className="text-red-500 text-sm">{formik.errors.pc_lastname}</span>
                            ) : null
                        }
                    />
                </div>
                
                
                
                <div className='mb-4 col-span-11 md:col-span-12'>
                    <DottedDivider text="Address" />
                </div>
                {/* <hr className="col-span-12 border-2 border-dotted" /> */}
                <div className='mb-4 col-span-11 md:col-span-6'>
                    <div className="mb-2 block">
                        <Label htmlFor="address_line_1" value='Address Line 1' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='address.address_line_1'
                        id='address_line_1'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter address line 1"
                        value={formik.values.address?.address_line_1}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.address?.address_line_1 && formik.errors.address?.address_line_1 ? "failure" : "gray"}
                        helperText={
                            formik.touched.address?.address_line_1 && formik.errors.address?.address_line_1 ? (
                                <span className="text-red-500 text-sm">{formik.errors.address?.address_line_1}</span>
                            ) : null
                        }
                    />
                </div>

                <div className='mb-4 col-span-11 md:col-span-6'>
                    <div className="mb-2 block">
                        <Label htmlFor="address_line_2" value='Address Line 2' />
                    </div>
                    <TextInput
                        name='address.address_line_2'
                        id='address_line_2'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter address line 2"
                        value={formik.values.address?.address_line_2}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.address?.address_line_2 && formik.errors.address?.address_line_2 ? "failure" : "gray"}
                        helperText={
                            formik.touched.address?.address_line_2 && formik.errors.address?.address_line_2 ? (
                                <span className="text-red-500 text-sm">{formik.errors.address?.address_line_2}</span>
                            ) : null
                        }
                    />
                </div>

                <div className='mb-4 col-span-11 md:col-span-3'>
                    <div className="mb-2 block">
                        <Label htmlFor="city" value='Area/City' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='address.city'
                        id='city'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter city"
                        value={formik.values.address?.city}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.address?.city && formik.errors.address?.city ? "failure" : "gray"}
                        helperText={
                            formik.touched.address?.city && formik.errors.address?.city ? (
                                <span className="text-red-500 text-sm">{formik.errors.address?.city}</span>
                            ) : null
                        }
                    />
                </div>

                <div className='mb-4 col-span-11 md:col-span-3'>
                    <div className="mb-2 block">
                        <Label htmlFor="state" value='State' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='address.state'
                        id='state'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter state"
                        value={formik.values.address?.state}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.address?.state && formik.errors.address?.state ? "failure" : "gray"}
                        helperText={
                            formik.touched.address?.state && formik.errors.address?.state ? (
                                <span className="text-red-500 text-sm">{formik.errors.address?.state}</span>
                            ) : null
                        }
                    />
                </div>

                <div className='mb-4 col-span-11 md:col-span-3'>
                    <div className="mb-2 block">
                        <Label htmlFor="country" value='Country' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='address.country'
                        id='country'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter country"
                        value={formik.values.address?.country}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.address?.country && formik.errors.address?.country ? "failure" : "gray"}
                        helperText={
                            formik.touched.address?.country && formik.errors.address?.country ? (
                                <span className="text-red-500 text-sm">{formik.errors.address?.country}</span>
                            ) : null
                        }
                    />
                </div>

                <div className='mb-4 col-span-11 md:col-span-3'>
                    <div className="mb-2 block">
                        <Label htmlFor="zip_code" value='Postal/Zip Code' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='address.zip_code'
                        id='zip_code'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter postal/zip code"
                        value={formik.values.address?.zip_code}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.address?.zip_code && formik.errors.address?.zip_code ? "failure" : "gray"}
                        helperText={
                            formik.touched.address?.zip_code && formik.errors.address?.zip_code ? (
                                <span className="text-red-500 text-sm">{formik.errors.address?.zip_code}</span>
                            ) : null
                        }
                    />
                </div>

                <div className="flex justify-end mt-6 col-span-3">
                    <Button
                        type='submit'
                        disabled={formik.isSubmitting}
                        className="w-full text-white bg-primary px-4 py-2 transition">
                        {formik.isSubmitting ? "Saving..." : (contactId ? "Update Contact" : "Create Contact")}
                    </Button>

                </div>
            </form>
        </>
    )
}

export default ContactForm;
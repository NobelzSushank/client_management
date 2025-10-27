'use client';

import roleService from '@/api/roleService';
import userService from '@/api/userService';
import { format } from 'date-fns';
import { Button, Label, Select, TextInput } from 'flowbite-react'
import { useFormik } from 'formik';
import { useParams, useRouter } from 'next/navigation';
import React, { useEffect, useState } from 'react'
import DatePicker from 'tailwind-datepicker-react'
import * as yup from 'yup';

const UserForm = () => {
    const router = useRouter();
    const {id} = useParams();
    const userId = id;

    const [loading, setLoading] = useState(true);
    const [roles, setRoles] = useState([]);
    const [show, setShow] = useState(false);
    const [selectedDate, setSelectedDate] = useState(null);
    const handleChange = (selectedDate) => {
        setSelectedDate(selectedDate)
        formik.setFieldValue(
            "dob", selectedDate ? new Date(selectedDate) : null,
        );
    }
    const handleClose = (state) => {
        setShow(state)
    }
    const options = {
        title: "Date Of Birth",
        autoHide: true,
        todayBtn: false,
        clearBtn: true,
        clearBtnText: "Clear",
        maxDate: new Date("2030-01-01"),
        minDate: new Date("1950-01-01"),
        theme: {
            background: "p-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-1 focus:ring-blue-300",
            todayBtn: "",
            clearBtn: "",
            icons: "",
            text: "",
            disabledText: "bg-gray-900",
            input: "",
            inputIcon: "",
            selected: "",
        },
        icons: {
            // () => ReactElement | JSX.Element
            prev: () => <span>Previous</span>,
            next: () => <span>Next</span>,
        },
        datepickerClassNames: "top-12",
        defaultDate: new Date(selectedDate),
        language: "en",
        disabledDates: [],
        weekDays: ["Mo", "Tu", "We", "Th", "Fr", "Sa", "Su"],
        inputNameProp: "date",
        inputIdProp: "date",
        inputPlaceholderProp: "Select Date",
        inputDateFormatProp: {
            day: "numeric",
            month: "long",
            year: "numeric"
        }
    }

    const validationSchema = yup.object({
        name: yup.string().required("Name is required"),
        email: yup.string().email("Invalid email").required("Email is required"),
        role_id: yup.string().required("Role is required"),
        first_name: yup.string().required("First name is required"),
        last_name: yup.string().required("Last name is required"),
        phone_no: yup.string().required("Mobile Number is required"),
        dob: yup.date().nullable(),
        status: yup.string().required("Status is required"),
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
            name: "",
            email: "",
            role_id: "",
            first_name: "",
            last_name: "",
            phone_no: "",
            dob: "",
            status: "",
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
                const payload = {
                    ...values,
                    dob: values.dob ? format(new Date(values.dob), "yyyy-MM-dd") : null,
                };
                if (userId) {
                    await userService.updateUser(userId, payload);
                } else {
                    await userService.storeUser(payload);
                }
                router.push("/user");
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
                if (userId) {
                    const [userData, rolesData] = await Promise.all([
                        userService.showUser(userId),
                        roleService.fetchAllRoles(),
                    ]);
                    formik.setValues({
                        name: userData.data.name || "",
                        email: userData.data.email || "",
                        role_id: userData.data.role_id ? String(userData.data.role_id) : "",
                        first_name: userData.data.first_name || "",
                        last_name: userData.data.last_name || "",
                        phone_no: userData.data.phone_no || "",
                        dob: userData.data.dob ? format(new Date(userData.data.dob), "MMMM dd, yyyy") : "",
                        status: userData.data.status || "",
                        address: {
                            address_line_1: userData.data?.address?.address_line_1 || "",
                            address_line_2: userData.data?.address?.address_line_2 || "",
                            city: userData.data?.address?.city || "",
                            state: userData.data?.address?.state || "",
                            country: userData.data?.address?.country || "",
                            zip_code: userData.data?.address?.zip_code || "",
                        },
                    });
                    setSelectedDate(new Date(userData.data.dob));
                    setRoles(rolesData.data || rolesData);
                } else {
                    const rolesData = await roleService.fetchAllRoles()
                    setRoles(rolesData.data || rolesData);
                }

            } catch (error) {
                console.error("Error loading user or roles:", error);
            } finally {
                setLoading(false);
            }
        };

        fetchData();
    }, [userId]);

    if (loading) return <p className="text-center py-8">Loading user data...</p>;

    return (
        <>
            <form className="grid grid-cols-1 md:grid-cols-12 gap-6" onSubmit={formik.handleSubmit}>
                <div className="mb-4 col-span-11 md:col-span-3">
                    <div className="mb-2 block">
                        <Label htmlFor="name" value="Username" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name="name"
                        id="name"
                        type="text"
                        sizing='md'
                        className='form-control'
                        placeholder="Username"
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
                <div className="mb-4 col-span-11 md:col-span-3">
                    <div className="mb-2 block">
                        <Label htmlFor="role" value="User Role" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <Select
                        name="role_id"
                        id="role"
                        sizing='md'
                        className="form-control"
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        value={formik.values.role_id}
                        color={formik.touched.role_id && formik.errors.role_id ? "failure" : "gray"}
                        helperText={
                            formik.touched.role_id && formik.errors.role_id ? (
                                <span className="text-red-500 text-sm">{formik.errors.role_id}</span>
                            ) : null
                        }
                        required
                    >
                        <option value="">Select Role {formik.values.role_id}</option>
                        {roles.map((role) => (
                            <option key={role.id} value={role.id}>
                                {role.name}
                            </option>
                        ))}
                    </Select>
                </div>
                <div className='mb-4 col-span-11 md:col-span-6'>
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
                <div className='mb-4 col-span-11 md:col-span-3'>
                    <div className="mb-2 block">
                        <Label htmlFor="first_name" value='First Name' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='first_name'
                        id='first_name'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter first name"
                        value={formik.values.first_name}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.first_name && formik.errors.first_name ? "failure" : "gray"}
                        helperText={
                            formik.touched.first_name && formik.errors.first_name ? (
                                <span className="text-red-500 text-sm">{formik.errors.first_name}</span>
                            ) : null
                        }
                    />
                </div>
                <div className='mb-4 col-span-11 md:col-span-3'>
                    <div className="mb-2 block">
                        <Label htmlFor="last_name" value='Last Name' />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <TextInput
                        name='last_name'
                        id='last_name'
                        type='text'
                        sizing='md'
                        className='form-control'
                        placeholder="Enter last name"
                        value={formik.values.last_name}
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        color={formik.touched.last_name && formik.errors.last_name ? "failure" : "gray"}
                        helperText={
                            formik.touched.last_name && formik.errors.last_name ? (
                                <span className="text-red-500 text-sm">{formik.errors.last_name}</span>
                            ) : null
                        }
                    />
                </div>
                <div className='mb-4 col-span-11 md:col-span-6'>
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
                        placeholder="Enter last name"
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
                <div className='mb-4 col-span-11 md:col-span-6'>
                    <div className="mb-2 block">
                        <Label htmlFor="dob" value='Date Of Birth' />
                    </div>
                    <DatePicker
                        options={options}
                        onChange={handleChange}
                        show={show}
                        setShow={handleClose}
                    />
                </div>
                <div className="mb-4 col-span-11 md:col-span-6">
                    <div className="mb-2 block">
                        <Label htmlFor="status" value="Status" />
                        <span className="pl-1 text-error">*</span>
                    </div>
                    <Select
                        name="status"
                        id="status"
                        sizing='md'
                        className="form-control"
                        onChange={formik.handleChange}
                        onBlur={formik.handleBlur}
                        value={formik.values.status}
                        color={formik.touched.status && formik.errors.status ? "failure" : "gray"}
                        helperText={
                            formik.touched.status && formik.errors.status ? (
                                <span className="text-red-500 text-sm">{formik.errors.status}</span>
                            ) : null
                        }
                        required
                    >
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </Select>
                </div>
                <hr className="col-span-12 border-2 border-dotted" />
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
                        <span className="pl-1 text-error">*</span>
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
                        placeholder="Enter address line 2"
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
                        placeholder="Enter address line 2"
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
                        placeholder="Enter address line 2"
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
                        placeholder="Enter address line 2"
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
                        {formik.isSubmitting ? "Saving..." : (userId ? "Update User" : "Create User")}
                    </Button>

                </div>
            </form>
        </>
    )
}

export default UserForm;
'use client';

import { Button, Label, TextInput } from 'flowbite-react';
import Link from 'next/link';
import React from 'react';
import * as yup from 'yup';
import { useFormik } from 'formik';
import { useDispatch } from 'react-redux';
import { loginUser } from './store';
import { useRouter } from 'next/navigation';

const AuthLogin = () => {
    const dispatch = useDispatch();
    const router = useRouter();

    const validationSchema = yup.object({
        email: yup.string()
            .email("Invalid email format")
            .required("Email is required"),
        password: yup.string()
            .required("Password is required"),
    });


    const formik = useFormik({
        initialValues: {
            email: "",
            password: "",
        },
        validationSchema,
        onSubmit: async (values) => {
            try {
                const result = await dispatch(loginUser(values)).unwrap();
                console.log("RESULT : ", result.data);
                if (result.data.access_token) {
                    router.push("/dashboard");
                }
            } catch (error) {
                toast.error(error.message || "Login Failed.");
            }
            console.log("Form submitted:", values);
        },
    });

  return (
    <>
    <form onSubmit={formik.handleSubmit}>
        <div  className='mb-4'>
            <div className="mb-2 block">
                <Label htmlFor="email" value='Email' />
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
        <div  className='mb-4'>
            <div className="mb-2 block">
                <Label htmlFor="pwd" value='Password' />
            </div>
            <TextInput
                id="pwd"
                name="password"
                type="password"
                sizing='md'
                className='form-control'
                placeholder="Enter password"
                value={formik.values.password}
                onChange={formik.handleChange}
                onBlur={formik.handleBlur}
                color={formik.touched.password && formik.errors.password ? "failure" : "gray"}
                helperText={
                    formik.touched.password && formik.errors.password ? (
                    <span className="text-red-500 text-sm">{formik.errors.password}</span>
                    ) : null
                }
            />
        </div>
        <div className="flex justify-between my-5">
            <Link
                href={"/"}
                className='text-primary text-sm font-medium'
            >
                Forgot Password?
            </Link>
        </div>
        <Button type='submit' className="w-full text-white bg-primary">Sign in</Button>
    </form>
    </>
  );
}

export default AuthLogin
import Link from "next/link";
import AuthLogin from "./forms/AuthLogin";

const Login = () => {
    return (
        <>
            <div className="relative overflow-hidden h-screen bg-muted dark:bg-dark">
                <div className="flex h-full justify-center items-center px-4">
                    <div
                        className="rounded-lg dark:shadow-dark-md shadow-md bg-white dark:bg-darkgray p-6 relative w-full break-words md:w-[450px] border-none"
                    >
                        <div className="flex h-full flex-col justify-center gap-2 p-0 w-full">
                            <AuthLogin />
                            <div className="flex gap-2 text-base text-ld font-medium mt-6 items-center justify-center">
                                <Link
                                    href={"/register"}
                                    className="text-primary text-sm font-medium"
                                >
                                    Create an account
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}

export default Login;
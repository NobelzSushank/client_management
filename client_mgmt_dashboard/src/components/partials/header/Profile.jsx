import { logoutUser } from "@/app/(auth)/forms/store";
import { Icon } from "@iconify/react";
import { Dropdown, DropdownItem, DropdownDivider, Button, Avatar } from "flowbite-react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { useDispatch } from "react-redux";

const Profile = () => {
    const dispatch = useDispatch();
    const router = useRouter();

    const handleLogoutClick = async () => {
        try {
            await dispatch(logoutUser()).unwrap(); // hits the API
            router.push("/"); // redirect to login page
        } catch (err) {
            console.error(err);
        }
    };
    return (
        <div className="relative group/menu">
            <Dropdown
                arrowIcon={false}
                inline
                label={
                    <Avatar alt="User settings" className="w-10 h-10" img="https://flowbite.com/docs/images/people/profile-picture-5.jpg" rounded />
                }
            >
                    <DropdownItem
                        as={Link}
                        href="#"
                        className="px-3 py-3 flex items-center bg-hover group/link w-full gap-3 text-dark"
                    >
                        <Icon
                            icon="solar:user-circle-outline"
                            height={20}
                        />
                        Dashboard
                    </DropdownItem>
                    <DropdownDivider />
                    <div className="p-3 pt-0">
                    <Button
                        size={'sm'}
                        className="mt-2 border border-primary text-primary bg-transparent hover:bg-lightprimary outline-none focus:outline-none w-full"
                        onClick={handleLogoutClick}
                    >
                        Logout
                    </Button>
                    </div>

                </Dropdown>
        </div>
    );
}

export default Profile;
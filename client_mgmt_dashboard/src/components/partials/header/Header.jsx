'use client';

import { React, useEffect, useState } from 'react'
import { Navbar } from "flowbite-react";
import Profile from './Profile';

const Header = () => {
  const [isSticky, setIsSticky] = useState(false);

  useEffect(() => {
    const handleScroll = () => {
      if (window.scrollY > 50) {
        setIsSticky(true);
      } else {
        setIsSticky(false);
      }
    };

    window.addEventListener("scroll", handleScroll);

    return () => {
      window.removeEventListener("scroll", handleScroll);
    };
  }, []);

  // mobile-sidebar
  const [isOpen, setIsOpen] = useState(false);
  const handleClose = () => setIsOpen(false);

  return (
    <>
    <header
      className={`sticky top-[62px] z-[5] flex-row-reverse boxShadow-lg
          ${isSticky
            ? "bg-lightgray dark:bg-dark shadow-md fixed w-full"
            : "bg-transparent"
          }
        `}
        >
          <Navbar
            fluid
            className={`rounded-none bg-transparent dark:bg-transparent py-4 sm:px-30 px-4`}
          >

            <div className="flex gap-3 items-center justify-end w-full">
              <div className="flex gap-2 items-center">
                <Profile />
              </div>
            </div>
            
          </Navbar>
        </header>
        <div className="border-b border-gray-200 dark:border-gray-700"></div>
        </>
  )
}

export default Header
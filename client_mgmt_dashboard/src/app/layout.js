import { Geist, Geist_Mono } from "next/font/google";
import './css/globals.css';
import ContextProvider from "./providers/ContextProvider";
import { Flowbite, ThemeModeScript } from "flowbite-react";
import customTheme from "@/utils/theme/custom-theme";
// import 'flowbite/dist/flowbite.css';

const geistSans = Geist({
  variable: "--font-geist-sans",
  subsets: ["latin"],
});

const geistMono = Geist_Mono({
  variable: "--font-geist-mono",
  subsets: ["latin"],
});

export const metadata = {
  title: process.env.NEXT_PUBLIC_APP_NAME,
};

export default function RootLayout({ children }) {
  return (
    <html lang="en">
      <head>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
        <ThemeModeScript />
      </head>
      <body className={`${geistSans.variable} ${geistMono.variable}`}>
        <Flowbite theme={{theme: customTheme}}>
          <ContextProvider>{children}</ContextProvider>
        </Flowbite>
      </body>
    </html>
  );
}

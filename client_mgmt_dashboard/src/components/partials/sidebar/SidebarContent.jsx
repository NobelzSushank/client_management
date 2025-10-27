import { uniqueId } from "lodash";

const SidebarContent = [
  {
    heading: "Main",
    children: [
      {
        name: "Dashboard",
        icon: "solar:widget-add-line-duotone",
        id: uniqueId(),
        url: "/dashboard",
      },
      {
        name: "Contact",
        icon: "mdi:contact-outline",
        id: uniqueId(),
        url: "/contact",
      },
      {
        name: "Leads",
        icon: "mdi:bar-chart",
        id: uniqueId(),
        url: "/lead",
      },
    ],
  },
  {
    heading: "Users",
    children: [
      {
        name: "User",
        icon: "mdi-light:account",
        id: uniqueId(),
        url: "/user",

      },
      {
        name: "User Role",
        icon: "solar:bedside-table-3-linear",
        id: uniqueId(),
        url: "/role",

      },
    ],
  },
];

export default SidebarContent;

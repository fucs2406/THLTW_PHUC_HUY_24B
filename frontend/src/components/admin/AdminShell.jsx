"use client";

import { usePathname } from "next/navigation";
import Sidebar from "./Sidebar";
import Topbar from "./Topbar";

// Khung trang quản trị. Riêng /admin/login không có Sidebar, Topbar.
// Buổi 5: component này kiểm tra thêm việc đã đăng nhập hay chưa.
export default function AdminShell({ children }) {
  const pathname = usePathname();

  if (pathname === "/admin/login") {
    return <main className="flex min-h-screen items-center justify-center bg-gray-100 p-4">{children}</main>;
  }

  return (
    <div className="flex min-h-screen">
      <Sidebar />
      <div className="flex flex-1 flex-col">
        <Topbar />
        <main className="flex-1 p-6">{children}</main>
      </div>
    </div>
  );
}

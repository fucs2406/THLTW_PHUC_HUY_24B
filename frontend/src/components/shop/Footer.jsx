import Link from "next/link";
import { menus, settings } from "@/data/mock";

export default function Footer() {
  const footerMenus = menus.filter((m) => m.position === "footer" && m.status === 1);

  return (
    <footer className="mt-12 border-t bg-white">
      <div className="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm sm:grid-cols-3">
        <div>
          <p className="font-semibold text-brand">{settings.site_name}</p>
          <p className="mt-2 text-gray-500">Website bán hàng — đồ án Thực hành Lập trình Web.</p>
        </div>
        <div>
          <p className="font-semibold">Liên hệ</p>
          <p className="mt-2 text-gray-500">
            Hotline: {settings.hotline}<br />Email: {settings.email}<br />{settings.address}
          </p>
        </div>
        <div>
          <p className="font-semibold">Thông tin</p>
          <ul className="mt-2 space-y-1 text-gray-500">
            {footerMenus.map((m) => (
              <li key={m.id}><Link href={m.link} className="hover:text-brand">{m.name}</Link></li>
            ))}
          </ul>
        </div>
      </div>
      <p className="border-t py-3 text-center text-xs text-gray-400">© 2026 {settings.site_name}</p>
    </footer>
  );
}

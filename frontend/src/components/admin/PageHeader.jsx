import Link from "next/link";

// Tiêu đề trang quản trị + nút hành động (nếu có)
export default function PageHeader({ title, actionHref, actionLabel }) {
  return (
    <div className="mb-6 flex items-center justify-between">
      <h1 className="text-2xl font-bold">{title}</h1>
      {actionHref && <Link href={actionHref} className="btn">{actionLabel}</Link>}
    </div>
  );
}

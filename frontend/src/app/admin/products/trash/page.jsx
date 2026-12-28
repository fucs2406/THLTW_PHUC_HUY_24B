import Link from "next/link";
import SearchForm from "@/components/admin/SearchForm";
import TrashTable from "@/components/admin/TrashTable";

export const metadata = { title: "Thùng rác sản phẩm" };

export default async function ProductTrashPage({ searchParams }) {
  const { q = "", page = "1" } = await searchParams;
  return (
    <div>
      <div className="mb-6 flex items-center justify-between">
        <h1 className="text-2xl font-bold">Thùng rác sản phẩm</h1>
        <Link href="/admin/products" className="btn-outline">← Danh sách sản phẩm</Link>
      </div>
      <SearchForm action="/admin/products/trash" defaultValue={q} placeholder="Tên sản phẩm..." />
      <TrashTable key={q} q={q} page={page} />
    </div>
  );
}

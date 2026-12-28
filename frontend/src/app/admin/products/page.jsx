import Link from "next/link";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import ProductTable from "@/components/admin/ProductTable";
import Alert from "@/components/ui/Alert";

export const metadata = { title: "Quản lý sản phẩm" };

// Thông báo sau khi form Thêm/Sửa chuyển về trang này (?success=...)
const MESSAGES = {
  created: "Thêm sản phẩm thành công.",
  updated: "Cập nhật sản phẩm thành công.",
};

export default async function AdminProductsPage({ searchParams }) {
  const { q = "", page = "1", success } = await searchParams;
  return (
    <div>
      <PageHeader title="Quản lý sản phẩm" actionHref="/admin/products/create" actionLabel="+ Thêm sản phẩm" />
      <Alert>{MESSAGES[success]}</Alert>
      <div className="flex items-start justify-between gap-4">
        <SearchForm action="/admin/products" defaultValue={q} placeholder="Tên hoặc SKU..." />
        <Link href="/admin/products/trash" className="btn-outline">Thùng rác</Link>
      </div>
      {/* key: đổi từ khóa tìm kiếm thì tạo lại bảng, xóa thông báo cũ */}
      <ProductTable key={q} q={q} page={page} />
    </div>
  );
}

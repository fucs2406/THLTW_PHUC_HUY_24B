import Link from "next/link";
import { products, getCategoryName, getBrandName } from "@/data/mock";
import { formatPrice } from "@/lib/format";
import StatCard from "@/components/admin/StatCard";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export default function AdminHomePage() {
  const visibleCount = products.filter((p) => p.status === 1).length;
  const featuredCount = products.filter((p) => p.is_featured === 1).length;
  const outOfStockCount = products.filter((p) => p.quantity === 0).length;
  const recentProducts = [...products].sort((a, b) => b.id - a.id).slice(0, 5);

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">Tổng quan</h1>

      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Tổng sản phẩm" value={products.length} />
        <StatCard label="Đang hiển thị" value={visibleCount} />
        <StatCard label="Sản phẩm nổi bật" value={featuredCount} />
        <StatCard label="Hết hàng" value={outOfStockCount} />
      </div>

      <section>
        <div className="mb-3 flex items-center justify-between">
          <h2 className="text-lg font-semibold">Sản phẩm mới thêm gần đây</h2>
          <Link href="/admin/products" className="text-sm text-brand hover:underline">Xem tất cả →</Link>
        </div>
        <Table headers={["ID", "SKU", "Tên sản phẩm", "Danh mục", "Thương hiệu", "Giá", "Trạng thái", ""]}>
          {recentProducts.map((p) => (
            <tr key={p.id}>
              <td>{p.id}</td>
              <td>{p.sku}</td>
              <td className="font-medium">{p.name}</td>
              <td>{getCategoryName(p.category_id)}</td>
              <td>{getBrandName(p.brand_id)}</td>
              <td>{formatPrice(p.sale_price ?? p.price)}</td>
              <td><StatusBadge status={p.status} /></td>
              <td><Link href={`/admin/products/${p.id}/edit`} className="text-brand">Sửa</Link></td>
            </tr>
          ))}
        </Table>
      </section>
    </div>
  );
}

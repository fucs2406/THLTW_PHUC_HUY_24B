import Link from "next/link";
import { products, getCategoryName, getBrandName } from "@/data/mock";
import { paginate } from "@/lib/paginate";
import { formatPrice } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata = { title: "Quản lý sản phẩm" };

export default async function AdminProductsPage({ searchParams }) {
  const { q = "", page } = await searchParams;
  const filtered = products.filter((p) =>
    `${p.name} ${p.sku}`.toLowerCase().includes(q.toLowerCase())
  );
  const { data, meta } = paginate(filtered, page, 5);

  return (
    <div>
      <PageHeader title="Quản lý sản phẩm" actionHref="/admin/products/create" actionLabel="+ Thêm sản phẩm" />
      <SearchForm action="/admin/products" defaultValue={q} placeholder="Tên hoặc SKU..." />

      <Table headers={["ID", "SKU", "Tên sản phẩm", "Danh mục", "Thương hiệu", "Giá", "Tồn", "Trạng thái", "Thao tác"]}>
        {data.map((p) => (
          <tr key={p.id}>
            <td>{p.id}</td>
            <td>{p.sku}</td>
            <td className="font-medium">{p.name}</td>
            <td>{getCategoryName(p.category_id)}</td>
            <td>{getBrandName(p.brand_id)}</td>
            <td>{formatPrice(p.sale_price ?? p.price)}</td>
            <td>{p.quantity}</td>
            <td><StatusBadge status={p.status} /></td>
            <td className="space-x-3 whitespace-nowrap">
              <Link href={`/admin/products/${p.id}/edit`} className="text-brand">Sửa</Link>
              <button className="text-accent">Xóa</button>
            </td>
          </tr>
        ))}
      </Table>

      <p className="mt-3 text-sm text-gray-500">Tổng: {meta.total} sản phẩm</p>
      <Pagination meta={meta} basePath="/admin/products" query={q ? { q } : {}} />
    </div>
  );
}

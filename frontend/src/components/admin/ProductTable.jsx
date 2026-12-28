"use client";
import { useEffect, useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { productService } from "@/services/apiService";
import { getErrorMessage } from "@/lib/axios";
import { formatPrice } from "@/lib/format";
import Alert from "@/components/ui/Alert";
import Pagination from "@/components/ui/Pagination";
import StatusBadge from "./StatusBadge";
import Table from "./Table";
import ProductThumbCell from "./ProductThumbCell";

const PER_PAGE = 5;

// q, page: lấy từ URL ở page.jsx rồi truyền vào
export default function ProductTable({ q, page }) {
  const router = useRouter();
  const [result, setResult] = useState(null); // { data: [...], meta: {...} }
  const [error, setError] = useState("");
  const [notice, setNotice] = useState("");
  const [reloadKey, setReloadKey] = useState(0); // tăng lên 1 => tải lại danh sách

  // Gọi API mỗi khi q, page hoặc reloadKey thay đổi
  useEffect(() => {
    let ignore = false; // bỏ qua kết quả cũ nếu người dùng đã chuyển trang khác
    productService
      .getAll({ keyword: q || undefined, page, per_page: PER_PAGE })
      .then((res) => {
        if (!ignore) {
          setResult(res.data); // Laravel trả { data, links, meta }
          setError("");
        }
      })
      .catch((err) => {
        if (!ignore) setError(getErrorMessage(err));
      });
    return () => {
      ignore = true;
    };
  }, [q, page, reloadKey]);

  async function handleDelete(product) {
    if (!window.confirm(`Chuyển "${product.name}" vào thùng rác?`)) return;
    try {
      const res = await productService.remove(product.id);
      setNotice(res.data.message);
      setError("");
      const { current_page } = result.meta;
      if (result.data.length === 1 && current_page > 1) {
        // Vừa xóa dòng cuối cùng của trang -> lùi về trang trước
        const params = new URLSearchParams(q ? { q } : {});
        params.set("page", current_page - 1);
        router.push(`/admin/products?${params}`);
      } else {
        setReloadKey((k) => k + 1);
      }
    } catch (err) {
      setError(getErrorMessage(err));
    }
  }

  if (error && !result) return <Alert type="error">{error}</Alert>;
  if (!result) return <p className="py-6 text-center text-gray-500">Đang tải dữ liệu...</p>;

  const { data: products, meta } = result;

  return (
    <div>
      <Alert type="error">{error}</Alert>
      <Alert>{notice}</Alert>
      <Table headers={["ID", "Ảnh", "SKU", "Tên sản phẩm", "Danh mục", "Nhãn hàng", "Giá bán", "Tồn", "Trạng thái", "Thao tác"]}>
        {products.length === 0 && (
          <tr>
            <td colSpan={10} className="text-center text-gray-500">Không có sản phẩm nào.</td>
          </tr>
        )}
        {products.map((p) => (
          <tr key={p.id}>
            <td>{p.id}</td>
            <td><ProductThumbCell product={p} /></td>
            <td>{p.sku}</td>
            <td className="font-medium">{p.name}</td>
            <td>{p.category?.name ?? "—"}</td>
            <td>{p.brand?.name ?? "—"}</td>
            <td>{formatPrice(p.final_price)}</td>
            <td>{p.quantity}</td>
            <td><StatusBadge status={p.status} /></td>
            <td className="space-x-3 whitespace-nowrap">
              <Link href={`/admin/products/${p.id}/edit`} className="text-brand">Sửa</Link>
              <button onClick={() => handleDelete(p)} className="text-accent">Xóa</button>
            </td>
          </tr>
        ))}
      </Table>
      <p className="mt-3 text-sm text-gray-500">Tổng: {meta.total} sản phẩm</p>
      <Pagination meta={meta} basePath="/admin/products" query={q ? { q } : {}} />
    </div>
  );
}

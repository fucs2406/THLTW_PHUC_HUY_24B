"use client";
import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { productService } from "@/services/apiService";
import { getErrorMessage } from "@/lib/axios";
import { formatDate, formatPrice } from "@/lib/format";
import Alert from "@/components/ui/Alert";
import Pagination from "@/components/ui/Pagination";
import Table from "./Table";
import ProductThumbCell from "./ProductThumbCell";

const PER_PAGE = 5;

export default function TrashTable({ q, page }) {
  const router = useRouter();
  const [result, setResult] = useState(null);
  const [error, setError] = useState("");
  const [notice, setNotice] = useState("");
  const [reloadKey, setReloadKey] = useState(0);

  useEffect(() => {
    let ignore = false;
    productService
      .getTrashed({ keyword: q || undefined, page, per_page: PER_PAGE })
      .then((res) => {
        if (!ignore) {
          setResult(res.data);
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

  // Dùng chung cho Phục hồi và Xóa vĩnh viễn: gọi API -> báo kết quả -> tải lại
  async function runAction(action, product, question) {
    if (!window.confirm(question)) return;
    try {
      const res = await action(product.id);
      setNotice(res.data.message);
      setError("");
      const { current_page } = result.meta;
      if (result.data.length === 1 && current_page > 1) {
        const params = new URLSearchParams(q ? { q } : {});
        params.set("page", current_page - 1);
        router.push(`/admin/products/trash?${params}`);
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
      <Table headers={["ID", "Ảnh", "Tên sản phẩm", "Danh mục", "Giá bán", "Ngày xóa", "Thao tác"]}>
        {products.length === 0 && (
          <tr>
            <td colSpan={7} className="text-center text-gray-500">Thùng rác trống.</td>
          </tr>
        )}
        {products.map((p) => (
          <tr key={p.id}>
            <td>{p.id}</td>
            <td><ProductThumbCell product={p} /></td>
            <td className="font-medium">{p.name}</td>
            <td>{p.category?.name ?? "—"}</td>
            <td>{formatPrice(p.final_price)}</td>
            {/* API trả "2026-10-14 09:30:00" -> đổi khoảng trắng thành T để Date đọc được */}
            <td>{p.deleted_at ? formatDate(p.deleted_at.replace(" ", "T")) : "—"}</td>
            <td className="space-x-3 whitespace-nowrap">
              <button
                onClick={() => runAction(productService.restore, p, `Phục hồi "${p.name}"?`)}
                className="text-brand"
              >
                Phục hồi
              </button>
              <button
                onClick={() => runAction(productService.forceDelete, p, `Xóa VĨNH VIỄN "${p.name}"? Không thể hoàn tác!`)}
                className="text-accent"
              >
                Xóa vĩnh viễn
              </button>
            </td>
          </tr>
        ))}
      </Table>
      <p className="mt-3 text-sm text-gray-500">Trong thùng rác: {meta.total} sản phẩm</p>
      <Pagination meta={meta} basePath="/admin/products/trash" query={q ? { q } : {}} />
    </div>
  );
}

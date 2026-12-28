"use client";
import { useEffect, useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { catalogService, productService } from "@/services/apiService";
import { flattenCategories } from "@/lib/category";
import { getErrorMessage, getFieldErrors } from "@/lib/axios";
import Alert from "@/components/ui/Alert";
import Field from "@/components/ui/Field";

// Dùng chung: không có productId => form Thêm; có productId => form Sửa
export default function ProductForm({ productId }) {
  const isEdit = Boolean(productId);
  const router = useRouter();
  const [product, setProduct] = useState(null);
  const [categories, setCategories] = useState([]);
  const [brands, setBrands] = useState([]);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState("");
  const [errors, setErrors] = useState({}); // lỗi từng trường (422)
  const [preview, setPreview] = useState(null); // ảnh xem trước

  // Tải danh mục, nhãn hàng (và sản phẩm nếu đang sửa) cùng lúc
  useEffect(() => {
    const requests = [catalogService.getCategories(), catalogService.getBrands()];
    if (isEdit) requests.push(productService.getById(productId));

    Promise.all(requests)
      .then(([categoryRes, brandRes, productRes]) => {
        setCategories(flattenCategories(categoryRes.data.data));
        setBrands(brandRes.data.data);
        if (productRes) {
          setProduct(productRes.data.data);
          setPreview(productRes.data.data.thumbnail_url);
        }
      })
      .catch((err) => setError(getErrorMessage(err)))
      .finally(() => setLoading(false));
  }, [isEdit, productId]);

  function handleFileChange(e) {
    const file = e.target.files[0];
    if (file) setPreview(URL.createObjectURL(file)); // tạo link tạm để xem trước ảnh
  }

  async function handleSubmit(e) {
    e.preventDefault();
    const formData = new FormData(e.currentTarget); // lấy mọi ô có thuộc tính name

    // Checkbox không chọn thì không có trong FormData -> gửi rõ 1 hoặc 0
    formData.set("is_featured", formData.has("is_featured") ? "1" : "0");
    formData.set("status", formData.has("status") ? "1" : "0");

    // Không chọn ảnh mới -> bỏ trường thumbnail để Laravel giữ ảnh cũ
    const file = formData.get("thumbnail");
    if (!file || file.size === 0) formData.delete("thumbnail");

    setSaving(true);
    setError("");
    setErrors({});

    try {
      if (isEdit) {
        await productService.update(productId, formData);
      } else {
        await productService.create(formData);
      }
      router.push(`/admin/products?success=${isEdit ? "updated" : "created"}`);
    } catch (err) {
      setError(getErrorMessage(err));
      setErrors(getFieldErrors(err));
      setSaving(false);
    }
  }

  if (loading) return <p className="py-6 text-center text-gray-500">Đang tải dữ liệu...</p>;

  if (isEdit && !product) {
    return (
      <div>
        <Alert type="error">{error}</Alert>
        <Link href="/admin/products" className="btn-outline">Quay lại</Link>
      </div>
    );
  }

  const p = product ?? {};

  return (
    <form onSubmit={handleSubmit} className="space-y-4 rounded-lg border bg-white p-6">
      <Alert type="error">{error}</Alert>
      <div className="grid gap-4 md:grid-cols-2">
        <Field label="Tên sản phẩm *" error={errors.name}>
          <input name="name" defaultValue={p.name ?? ""} required className="input" />
        </Field>
        <Field label="Slug (bỏ trống để tự tạo)" error={errors.slug}>
          <input name="slug" defaultValue={p.slug ?? ""} className="input" />
        </Field>
        <Field label="Danh mục *" error={errors.category_id}>
          <select name="category_id" defaultValue={p.category?.id ?? ""} required className="input">
            <option value="">-- Chọn danh mục --</option>
            {categories.map((c) => <option key={c.id} value={c.id}>{c.label}</option>)}
          </select>
        </Field>
        <Field label="Nhãn hàng *" error={errors.brand_id}>
          <select name="brand_id" defaultValue={p.brand?.id ?? ""} required className="input">
            <option value="">-- Chọn nhãn hàng --</option>
            {brands.map((b) => <option key={b.id} value={b.id}>{b.name}</option>)}
          </select>
        </Field>
        <Field label="SKU *" error={errors.sku}>
          <input name="sku" defaultValue={p.sku ?? ""} required className="input" />
        </Field>
        <Field label="Số lượng tồn *" error={errors.quantity}>
          <input type="number" name="quantity" min={0} defaultValue={p.quantity ?? 0} required className="input" />
        </Field>
        <Field label="Giá bán *" error={errors.price}>
          <input type="number" name="price" min={0} defaultValue={p.price ?? ""} required className="input" />
        </Field>
        <Field label="Giá khuyến mãi" error={errors.sale_price}>
          <input type="number" name="sale_price" min={0} defaultValue={p.sale_price ?? ""} className="input" />
        </Field>
      </div>

      <Field label="Mô tả ngắn" error={errors.short_description}>
        <textarea name="short_description" rows={2} defaultValue={p.short_description ?? ""} className="input" />
      </Field>
      <Field label="Mô tả chi tiết" error={errors.description}>
        <textarea name="description" rows={4} defaultValue={p.description ?? ""} className="input" />
      </Field>
      <Field label="Ảnh đại diện (jpg, png, webp, tối đa 2MB)" error={errors.thumbnail}>
        <input type="file" name="thumbnail" accept="image/*" onChange={handleFileChange} className="input" />
      </Field>

      {preview && (
        // eslint-disable-next-line @next/next/no-img-element
        <img src={preview} alt="Xem trước" className="h-32 w-32 rounded border object-cover" />
      )}

      <div className="flex gap-6 text-sm">
        <label className="flex items-center gap-2">
          <input type="checkbox" name="is_featured" value="1" defaultChecked={Boolean(p.is_featured)} /> Sản phẩm nổi bật
        </label>
        <label className="flex items-center gap-2">
          <input type="checkbox" name="status" value="1" defaultChecked={p.status !== 0} /> Hiển thị
        </label>
      </div>

      <div className="flex gap-2">
        <button disabled={saving} className="btn disabled:opacity-50">
          {saving ? "Đang lưu..." : isEdit ? "Cập nhật" : "Thêm mới"}
        </button>
        <Link href="/admin/products" className="btn-outline">Quay lại</Link>
      </div>
    </form>
  );
}

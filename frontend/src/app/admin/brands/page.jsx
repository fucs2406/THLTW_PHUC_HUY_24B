import Link from "next/link";
import { brands, products } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Quản lý thương hiệu" };

export default async function AdminBrandsPage({ searchParams }) {
  const { edit } = await searchParams;
  const editing = brands.find((b) => b.id === Number(edit));
  const countProducts = (id) => products.filter((p) => p.brand_id === id).length;

  return (
    <div>
      <PageHeader title="Quản lý thương hiệu" />
      <div className="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
        <DemoForm key={editing?.id ?? "new"} className="h-fit space-y-4 rounded-lg border bg-white p-5">
          <h2 className="font-semibold">{editing ? `Sửa: ${editing.name}` : "Thêm thương hiệu"}</h2>
          <Field label="Tên thương hiệu"><input name="name" defaultValue={editing?.name} required className="input" /></Field>
          <Field label="Slug"><input name="slug" defaultValue={editing?.slug} className="input" /></Field>
          <Field label="Logo"><input type="file" name="logo" accept="image/*" className="input" /></Field>
          <label className="flex items-center gap-2 text-sm">
            <input type="checkbox" name="status" defaultChecked={editing ? editing.status === 1 : true} /> Hiển thị
          </label>
          <div className="flex gap-2">
            <button className="btn">{editing ? "Cập nhật" : "Thêm mới"}</button>
            {editing && <Link href="/admin/brands" className="btn-outline">Hủy</Link>}
          </div>
        </DemoForm>

        <Table headers={["ID", "Tên thương hiệu", "Slug", "Số sản phẩm", "Trạng thái", "Thao tác"]}>
          {brands.map((b) => (
            <tr key={b.id}>
              <td>{b.id}</td>
              <td className="font-medium">{b.name}</td>
              <td>{b.slug}</td>
              <td>{countProducts(b.id)}</td>
              <td><StatusBadge status={b.status} /></td>
              <td className="space-x-3">
                <Link href={`/admin/brands?edit=${b.id}`} className="text-brand">Sửa</Link>
                <button className="text-accent">Xóa</button>
              </td>
            </tr>
          ))}
        </Table>
      </div>
    </div>
  );
}

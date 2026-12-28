import Link from "next/link";
import { postCategories, posts } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Chủ đề bài viết" };

export default async function AdminPostCategoriesPage({ searchParams }) {
  const { edit } = await searchParams;
  const editing = postCategories.find((c) => c.id === Number(edit));
  const countPosts = (id) => posts.filter((p) => p.post_category_id === id).length;

  return (
    <div>
      <PageHeader title="Chủ đề bài viết" />
      <div className="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
        <DemoForm key={editing?.id ?? "new"} className="h-fit space-y-4 rounded-lg border bg-white p-5">
          <h2 className="font-semibold">{editing ? `Sửa: ${editing.name}` : "Thêm chủ đề"}</h2>
          <Field label="Tên chủ đề"><input name="name" defaultValue={editing?.name} required className="input" /></Field>
          <Field label="Slug"><input name="slug" defaultValue={editing?.slug} className="input" /></Field>
          <label className="flex items-center gap-2 text-sm">
            <input type="checkbox" name="status" defaultChecked={editing ? editing.status === 1 : true} /> Hiển thị
          </label>
          <div className="flex gap-2">
            <button className="btn">{editing ? "Cập nhật" : "Thêm mới"}</button>
            {editing && <Link href="/admin/post-categories" className="btn-outline">Hủy</Link>}
          </div>
        </DemoForm>

        <Table headers={["ID", "Tên chủ đề", "Slug", "Số bài viết", "Trạng thái", "Thao tác"]}>
          {postCategories.map((c) => (
            <tr key={c.id}>
              <td>{c.id}</td>
              <td className="font-medium">{c.name}</td>
              <td>{c.slug}</td>
              <td>{countPosts(c.id)}</td>
              <td><StatusBadge status={c.status} /></td>
              <td className="space-x-3">
                <Link href={`/admin/post-categories?edit=${c.id}`} className="text-brand">Sửa</Link>
                <button className="text-accent">Xóa</button>
              </td>
            </tr>
          ))}
        </Table>
      </div>
    </div>
  );
}

import Link from "next/link";
import { posts, postCategories } from "@/data/mock";
import { paginate } from "@/lib/paginate";
import PostCard from "@/components/shop/PostCard";
import Pagination from "@/components/ui/Pagination";

export const metadata = { title: "Tin tức" };

export default async function PostsPage({ searchParams }) {
  const { category = "", page } = await searchParams;
  const current = postCategories.find((c) => c.slug === category);

  const list = posts
    .filter((p) => p.status === 1 && p.published_at)
    .filter((p) => !current || p.post_category_id === current.id)
    .sort((a, b) => b.published_at.localeCompare(a.published_at));
  const { data, meta } = paginate(list, page, 6);

  const tab = (active) => `rounded-full border px-3 py-1 text-sm ${active ? "border-brand bg-brand text-white" : "bg-white"}`;

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">{current?.name ?? "Tin tức"}</h1>
      <div className="flex flex-wrap gap-2">
        <Link href="/posts" className={tab(!current)}>Tất cả</Link>
        {postCategories.map((c) => (
          <Link key={c.id} href={`/posts?category=${c.slug}`} className={tab(current?.id === c.id)}>{c.name}</Link>
        ))}
      </div>
      {data.length === 0 ? (
        <p className="py-10 text-center text-gray-500">Chưa có bài viết.</p>
      ) : (
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          {data.map((p) => <PostCard key={p.id} post={p} />)}
        </div>
      )}
      <Pagination meta={meta} basePath="/posts" query={category ? { category } : {}} />
    </div>
  );
}

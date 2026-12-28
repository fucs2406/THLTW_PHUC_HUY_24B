import Link from "next/link";
import { notFound } from "next/navigation";
import { posts, postCategories } from "@/data/mock";
import { formatDate } from "@/lib/format";

function findPost(slug) {
  return posts.find((p) => p.slug === slug && p.status === 1);
}

export async function generateMetadata({ params }) {
  const { slug } = await params;
  return { title: findPost(slug)?.title ?? "Không tìm thấy" };
}

export default async function PostDetailPage({ params }) {
  const { slug } = await params;
  const post = findPost(slug);
  if (!post) notFound();
  const category = postCategories.find((c) => c.id === post.post_category_id);

  return (
    <article className="mx-auto max-w-3xl space-y-4 rounded-lg border bg-white p-6">
      <nav className="text-sm text-gray-500">
        <Link href="/posts" className="hover:text-brand">Tin tức</Link> /{" "}
        <Link href={`/posts?category=${category?.slug}`} className="hover:text-brand">{category?.name}</Link>
      </nav>
      <h1 className="text-3xl font-bold">{post.title}</h1>
      <p className="text-sm text-gray-500">{formatDate(post.published_at)} · {post.view_count} lượt xem</p>
      <p className="font-medium text-gray-700">{post.summary}</p>
      {/* Nội dung bài viết là HTML do quản trị viên soạn */}
      <div className="leading-relaxed [&_p]:mb-3" dangerouslySetInnerHTML={{ __html: post.content }} />
    </article>
  );
}

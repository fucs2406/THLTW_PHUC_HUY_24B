import Link from "next/link";
import { formatDate } from "@/lib/format";

export default function PostCard({ post }) {
  return (
    <Link href={`/posts/${post.slug}`} className="group block overflow-hidden rounded-lg border bg-white hover:shadow-md">
      <div className="flex aspect-video items-center justify-center bg-gray-100 p-4 text-center text-sm text-gray-400">
        {post.title}
      </div>
      <div className="space-y-1 p-4">
        <p className="text-xs text-gray-500">{formatDate(post.published_at)}</p>
        <h3 className="font-semibold group-hover:text-brand">{post.title}</h3>
        <p className="line-clamp-2 text-sm text-gray-600">{post.summary}</p>
      </div>
    </Link>
  );
}

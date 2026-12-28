import { notFound } from "next/navigation";
import { pages } from "@/data/mock";

function findPage(slug) {
  return pages.find((p) => p.slug === slug && p.status === 1);
}

export async function generateMetadata({ params }) {
  const { slug } = await params;
  return { title: findPage(slug)?.title ?? "Không tìm thấy" };
}

export default async function StaticPage({ params }) {
  const { slug } = await params;
  const page = findPage(slug);
  if (!page) notFound();

  return (
    <article className="mx-auto max-w-3xl rounded-lg border bg-white p-6">
      <h1 className="mb-4 text-3xl font-bold">{page.title}</h1>
      <div className="leading-relaxed [&_p]:mb-3" dangerouslySetInnerHTML={{ __html: page.content }} />
    </article>
  );
}

import Link from "next/link";
import { categories, products } from "@/data/mock";
import ProductGrid from "@/components/shop/ProductGrid";

export default function HomePage() {
  const visible = products.filter((p) => p.status === 1);
  const featured = visible.filter((p) => p.is_featured === 1).slice(0, 8);
  const latest = [...visible].sort((a, b) => b.id - a.id).slice(0, 4);

  return (
    <div className="space-y-10">
      {/* Banner */}
      <section className="rounded-xl bg-brand px-8 py-12 text-white">
        <h1 className="text-3xl font-bold">Công nghệ chính hãng – Giá tốt mỗi ngày</h1>
        <p className="mt-2 opacity-90">Miễn phí giao hàng cho đơn từ 500.000đ.</p>
        <Link href="/products" className="mt-6 inline-block rounded-md bg-white px-5 py-2 font-medium text-brand">
          Mua sắm ngay
        </Link>
      </section>

      {/* Danh mục */}
      <section>
        <h2 className="mb-4 text-xl font-semibold">Danh mục</h2>
        <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
          {categories.map((c) => (
            <Link key={c.id} href={`/products?category=${c.slug}`}
              className="rounded-lg border bg-white p-6 text-center font-medium hover:border-brand hover:text-brand">
              {c.name}
            </Link>
          ))}
        </div>
      </section>

      <section>
        <h2 className="mb-4 text-xl font-semibold">Sản phẩm nổi bật</h2>
        <ProductGrid products={featured} />
      </section>

      <section>
        <h2 className="mb-4 text-xl font-semibold">Sản phẩm mới</h2>
        <ProductGrid products={latest} />
      </section>
    </div>
  );
}

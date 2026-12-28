import Link from "next/link";
import { notFound } from "next/navigation";
import { products, getProductBySlug, getCategoryName, getBrandName } from "@/data/mock";
import { formatPrice } from "@/lib/format";
import ProductThumb from "@/components/shop/ProductThumb";
import ProductGrid from "@/components/shop/ProductGrid";

export async function generateMetadata({ params }) {
  const { slug } = await params;
  const product = getProductBySlug(slug);
  return { title: product ? product.name : "Không tìm thấy" };
}

export default async function ProductDetailPage({ params }) {
  const { slug } = await params;
  const product = getProductBySlug(slug);
  if (!product) notFound();

  const hasSale = product.sale_price !== null;
  const related = products
    .filter((p) => p.category_id === product.category_id && p.id !== product.id && p.status === 1)
    .slice(0, 4);

  return (
    <div className="space-y-10">
      <nav className="text-sm text-gray-500">
        <Link href="/" className="hover:text-brand">Trang chủ</Link> /{" "}
        <Link href="/products" className="hover:text-brand">Sản phẩm</Link> / {product.name}
      </nav>

      <div className="grid gap-8 md:grid-cols-2">
        <ProductThumb product={product} className="rounded-lg border" />

        <div className="space-y-4">
          <h1 className="text-2xl font-bold">{product.name}</h1>
          <p className="text-sm text-gray-500">
            Danh mục: {getCategoryName(product.category_id)} · Thương hiệu: {getBrandName(product.brand_id)} · SKU: {product.sku}
          </p>
          <div className="flex items-baseline gap-3">
            <span className="text-2xl font-bold text-accent">{formatPrice(hasSale ? product.sale_price : product.price)}</span>
            {hasSale && <span className="text-gray-400 line-through">{formatPrice(product.price)}</span>}
          </div>
          <p>{product.short_description}</p>
          <p className="text-sm">
            Tình trạng: {product.quantity > 0 ? `Còn ${product.quantity} sản phẩm` : <span className="text-accent">Hết hàng</span>}
          </p>

          <div className="flex items-center gap-3">
            <input type="number" min={1} defaultValue={1} className="input w-20" />
            <button className="btn" disabled={product.quantity === 0}>Thêm vào giỏ</button>
          </div>
        </div>
      </div>

      {related.length > 0 && (
        <section>
          <h2 className="mb-4 text-xl font-semibold">Sản phẩm liên quan</h2>
          <ProductGrid products={related} />
        </section>
      )}
    </div>
  );
}

import Link from "next/link";
import { formatPrice } from "@/lib/format";
import ProductThumb from "./ProductThumb";

export default function ProductCard({ product }) {
  const hasSale = product.sale_price !== null;

  return (
    <Link href={`/products/${product.slug}`} className="group overflow-hidden rounded-lg border bg-white hover:shadow-md">
      <ProductThumb product={product} />
      <div className="p-3">
        <h3 className="line-clamp-2 text-sm font-medium group-hover:text-brand">{product.name}</h3>
        <div className="mt-2 flex flex-wrap items-baseline gap-x-2">
          <span className="font-semibold text-accent">{formatPrice(hasSale ? product.sale_price : product.price)}</span>
          {hasSale && <span className="text-xs text-gray-400 line-through">{formatPrice(product.price)}</span>}
        </div>
        {product.quantity === 0 && <p className="mt-1 text-xs text-gray-500">Hết hàng</p>}
      </div>
    </Link>
  );
}

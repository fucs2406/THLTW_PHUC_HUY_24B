// Ảnh nhỏ trong bảng quản trị: có thumbnail_url thì hiện ảnh, không thì ô xám
export default function ProductThumbCell({ product }) {
  if (!product.thumbnail_url) {
    return <div className="h-12 w-12 rounded bg-gray-100" />;
  }
  // eslint-disable-next-line @next/next/no-img-element
  return <img src={product.thumbnail_url} alt={product.name} className="h-12 w-12 rounded object-cover" />;
}

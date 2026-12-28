// Ảnh sản phẩm: nếu chưa có thumbnail thì hiện khung xám chứa tên
export default function ProductThumb({ product, className = "" }) {
  if (product.thumbnail) {
    // eslint-disable-next-line @next/next/no-img-element
    return <img src={product.thumbnail} alt={product.name} className={`aspect-square w-full object-cover ${className}`} />;
  }
  return (
    <div className={`flex aspect-square w-full items-center justify-center bg-gray-100 p-4 text-center text-sm text-gray-400 ${className}`}>
      {product.name}
    </div>
  );
}

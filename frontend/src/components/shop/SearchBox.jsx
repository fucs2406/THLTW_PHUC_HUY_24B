// Form GET: bấm Tìm sẽ chuyển tới /products?q=... (không cần JavaScript)
export default function SearchBox() {
  return (
    <form action="/products" className="flex flex-1 gap-2">
      <input name="q" placeholder="Tìm sản phẩm..." className="input" />
      <button className="btn-outline">Tìm</button>
    </form>
  );
}
